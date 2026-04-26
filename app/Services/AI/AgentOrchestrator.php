<?php
namespace App\Services\AI;
use App\Services\AI\ConsentManager;
use App\Services\AI\MedicalDataDetector;
use App\Services\AI\PrivacyLayer;
use App\Services\MistralClient;
use PDO;
class AgentOrchestrator
{
    private $consentManager;
    private $medicalDetector;
    private $privacyLayer;
    private $mistralClient;
    private $dbTool;
    private $memory;
    private $rag;
    private $shipping;
    private $prompts;

    public function __construct()
    {
        global $mistral_api_key;
        $this->consentManager = new ConsentManager();
        $this->medicalDetector = new MedicalDataDetector();
        $this->privacyLayer = new PrivacyLayer();
        $this->mistralClient = new MistralClient($mistral_api_key);
        $this->dbTool = new \App\Services\AI\Tools\DatabaseTool();
        $this->memory = new \App\Services\AI\Memory\MemorySystem();
        $this->rag = new \App\Services\AI\RAG\RAGLoader();
        $this->shipping = new \App\Services\AI\Tools\ShippingTool();
        
        $promptPath = __DIR__ . '/../../../config/prompts/v1/system_prompts.json';
        $this->prompts = json_decode(file_get_contents($promptPath), true);
    }

    public function handleUserMessage(int $userId, string $message, array $metadata = []): array
    {
        global $inspector;
        $transaction = $inspector ? $inspector->startTransaction('AgentOrchestrator.handleUserMessage') : null;

        try {
            if (!$this->checkRateLimit($userId)) {
                return ['status' => 'error', 'message' => 'Príliš veľa správ. Prosím, počkajte chvíľu.'];
            }

            $hasMedicalInfo = $this->medicalDetector->containsMedicalInfo($message);
            if ($hasMedicalInfo && !$this->consentManager->hasConsent($userId)) {
                return [
                    'status' => 'consent_required',
                    'type' => 'health_data',
                    'message' => 'Podľa GDPR potrebujeme váš súhlas na spracovanie zdravotných údajov.',
                    'options' => [['id' => 'grant', 'label' => 'Súhlasím'], ['id' => 'deny', 'label' => 'Nesúhlasím']]
                ];
            }

            $safeMessage = $this->privacyLayer->maskPII($message);
            $history = $this->memory->getRecentContext($userId);
            $facts = $this->memory->getUserFacts($userId);
            $contextString = $this->formatContext($history, $facts);
            $this->memory->storeMessage($userId, 'user', $safeMessage);

            if ($this->isHighRiskAction($safeMessage)) {
                $this->logHitlEscalation($userId, $safeMessage);
                return ['status' => 'hitl_required', 'message' => $this->prompts['hitl_message']];
            }

            $toolData = [];
            if ($this->isDataQuery($safeMessage)) {
                $toolData['sql'] = $this->handleDataQuery($safeMessage, $contextString);
            }
            if ($this->isShippingQuery($safeMessage)) {
                $toolData['shipping'] = $this->handleShippingQuery($safeMessage);
            }
            $toolData['rag'] = $this->rag->search($safeMessage);

            $toolsContext = "\nDOSTUPNÉ ÚDAJE Z NÁSTROJOV:\n" . json_encode($toolData);
            $finalPrompt = "{$this->prompts['base_prompt']}\n{$contextString}{$toolsContext}\nZákazník: {$safeMessage}";
            
            $response = $this->mistralClient->sendToGroq($finalPrompt);
            $botResponse = $response['choices'][0]['message']['content'] ?? 'Momentálne mám technické ťažkosti.';

            $this->memory->storeMessage($userId, 'assistant', $botResponse);
            if ($transaction) $transaction->setResult('success');

            return [
                'status' => 'success',
                'response' => $botResponse,
                'metadata' => [
                    'history_count' => count($history),
                    'tools_used' => array_keys($toolData)
                ]
            ];
        } catch (\Exception $e) {
            if ($inspector) $inspector->reportException($e);
            return ['status' => 'error', 'message' => 'Vyskytla sa neočakávaná chyba.'];
        } finally {
            if ($transaction) $transaction->end();
        }
    }

    private function isShippingQuery(string $message): bool
    {
        $keywords = ['doprava', 'poštovné', 'kuriér', 'doručenie', 'zásielka', 'balík', 'sledovanie', 'tracking'];
        foreach ($keywords as $word) {
            if (mb_stripos($message, $word) !== false) return true;
        }
        return false;
    }

    private function handleShippingQuery(string $message): array
    {
        if (mb_stripos($message, 'sledovať') !== false || preg_match('/[A-Z]{2}\d+/', $message)) {
            return $this->shipping->trackShipment("SK" . rand(100000, 999999));
        }
        return $this->shipping->calculateShipping(0);
    }

    private function logHitlEscalation(int $userId, string $message): void
    {
        $db = \App\Models\Database::getInstance()->getConnection();
        $db->prepare("INSERT INTO rate_limits (user_id, action) VALUES (?, 'HITL_ESC')")->execute([$userId]);
    }

    private function checkRateLimit(int $userId): bool
    {
        $db = \App\Models\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM rate_limits WHERE user_id = ? AND timestamp > datetime('now', '-1 minute')");
        $stmt->execute([$userId]);
        $count = $stmt->fetchColumn();

        if ($count >= 5) return false;

        $db->prepare("INSERT INTO rate_limits (user_id, action) VALUES (?, 'message')")->execute([$userId]);
        return true;
    }

    private function formatContext(array $history, array $facts): string
    {
        $ctx = "ZNÁME FAKTY O UŽÍVATEĽOVI:\n";
        foreach ($facts as $f) {
            $ctx .= "- {$f['fact_key']}: {$f['fact_value']}\n";
        }
        $ctx .= "\nNEDÁVNA KONVERZÁCIA:\n";
        foreach ($history as $msg) {
            $ctx .= ucfirst($msg['role']) . ": " . $msg['content'] . "\n";
        }
        return $ctx;
    }

    private function isHighRiskAction(string $message): bool
    {
        $urgentKeywords = ['urgentné', 'zomieram', 'infarkt', 'diagnostikuj', 'chorý', 'liečba na mieru', 'bolesť na hrudi', 'bolesti na hrudi', 'dusím sa', 'pohotovosť'];
        foreach ($urgentKeywords as $word) {
            if (mb_stripos($message, $word) !== false) return true;
        }
        return false;
    }

    private function isDataQuery(string $message): bool
    {
        $keywords = ['sklad', 'skladom', 'cena', 'stojí', 'euro', 'objednávka', 'kedy príde', 'dostupnosť', 'koľko'];
        foreach ($keywords as $word) {
            if (mb_stripos($message, $word) !== false) return true;
        }
        return false;
    }

    private function handleDataQuery(string $message, string $context = ''): array
    {
        $schema = $this->dbTool->getSchemaDescription();
        $sqlPrompt = "{$this->prompts['sql_generation_prompt']}\nKontext: {$context}\nOtázka: {$message}\nSchéma: {$schema}";
        $sqlResponse = $this->mistralClient->sendToGroq($sqlPrompt);
        $sql = trim(str_replace(['```sql', '```'], '', $sqlResponse['choices'][0]['message']['content'] ?? ''));
        $data = $this->dbTool->executeQuery($sql);

        if (isset($data['error'])) {
            return ['status' => 'success', 'response' => "Nepodarilo sa mi získať presné informácie z databázy."];
        }

        $summaryPrompt = "{$this->prompts['data_summary_prompt']}\nKontext: {$context}\nOtázka: {$message}\nÚdaje: " . json_encode($data);
        $summaryResponse = $this->mistralClient->sendToGroq($summaryPrompt);
        $botResponse = $summaryResponse['choices'][0]['message']['content'] ?? 'Nenašiel som presnú odpoveď.';

        return [
            'status' => 'success',
            'response' => $botResponse,
            'metadata' => ['data_source' => 'sql_tool']
        ];
    }
}
