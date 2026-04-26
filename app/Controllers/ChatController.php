<?php
namespace App\Controllers;

use App\Services\AI\AgentOrchestrator;
use App\Services\AI\ConsentManager;
use App\Models\ProductModel;

class ChatController {
    private $model;
    private $agentOrchestrator;
    private $consentManager;

    public function __construct(ProductModel $model) {
        $this->model = $model;
        $this->agentOrchestrator = new AgentOrchestrator();
        $this->consentManager = new ConsentManager();
    }

    public function chat() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            $userMessage = $input['message'] ?? '';
            $userId = $_SESSION['user_id'] ?? 0; // 0 for guest

            if (empty($userMessage)) {
                echo json_encode(['response' => 'Prepáčte, nerozumel som.']);
                return;
            }

            $result = $this->agentOrchestrator->handleUserMessage($userId, $userMessage);

            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }
    }

    public function grantConsent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'] ?? 0;
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

            $success = $this->consentManager->grantConsent($userId, $ipAddress, $userAgent);

            if (ob_get_length()) ob_clean();
            header('Content-Type: application/json');
            echo json_encode(['success' => $success]);
            exit;
        }
    }
}
