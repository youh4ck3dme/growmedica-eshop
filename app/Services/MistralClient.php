<?php
namespace App\Services;

class MistralClient {
    private $apiKey;
    private $apiUrl = 'https://api.mistral.ai/v1/chat/completions';

    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }

    public function sendToGroq($prompt) {
        // Ponechávame názov metódy pre kompatibilitu, ale voláme Mistral
        $messages = [['role' => 'user', 'content' => $prompt]];
        return $this->sendToMistral($messages);
    }

    public function sendToMistral($messages, $model = 'mistral-tiny') {
        // Mock Mode for testing without API key
        if ($this->apiKey === 'Tvoj_Mistral_API_Key') {
            return $this->handleMockResponse($messages);
        }

        $ch = curl_init($this->apiUrl);
        // ... rest of the original code ...
        $data = [
            'model' => $model,
            'messages' => $messages,
            'max_tokens' => 500
        ];

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, JSON_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);

        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            return ['error' => $error_msg];
        }

        return json_decode($response, true);
    }

    private function handleMockResponse($messages) {
        $lastMessage = end($messages)['content'] ?? '';
        $content = 'Prepáčte, nerozumiem vašej požiadavke. Môžete ju prosím preformulovať?';

        if (stripos($lastMessage, 'Ahoj') !== false || stripos($lastMessage, 'Dobrý deň') !== false) {
            $content = "Dobrý deň! Som váš asistent GrowMedica. Ako vám môžem dnes pomôcť?";
        } 
        // 1. Check for Summary Prompts
        if (stripos($lastMessage, 'Sformuluj stručnú') !== false || stripos($lastMessage, 'získal tieto údaje') !== false) {
            if (stripos($lastMessage, 'CBD') !== false) {
                $content = "Áno, CBD olej 10% máme na sklade. Aktuálne máme 15 kusov za cenu 39.99 €.";
            } else {
                $content = "Vaša objednávka číslo 2 je momentálne v stave: Spracováva sa. Celková suma je 24.50 €.";
            }
        } 
        // 2. Check for Shipping/Tracking Prompts
        elseif (stripos($lastMessage, 'doprav') !== false || stripos($lastMessage, 'poštovné') !== false) {
            $content = "Doprava na vašu objednávku stojí 3.99 €. Ak nakúpite nad 50 €, dopravu máte zdarma!";
        } elseif (stripos($lastMessage, 'stav zásielky') !== false || stripos($lastMessage, 'sledova') !== false) {
            $content = "Vaša zásielka SK123456789 je momentálne na ceste. Podľa posledných informácií z depa Bratislava by mala byť doručená zajtra.";
        }
        // 3. Check for SQL Generation Prompts
        elseif (stripos($lastMessage, 'vygeneruj JEDEN SQL') !== false || stripos($lastMessage, 'sklad') !== false || stripos($lastMessage, 'CBD') !== false) {
            $content = "SELECT name, stock, price FROM products WHERE name LIKE '%CBD%'";
        } elseif (stripos($lastMessage, 'objednávka') !== false && stripos($lastMessage, '2') !== false) {
            $content = "SELECT id, customer_name, status, total_price FROM orders WHERE id = 2";
        }

        return [
            'choices' => [
                [
                    'message' => [
                        'role' => 'assistant',
                        'content' => $content
                    ]
                ]
            ]
        ];
    }
}
