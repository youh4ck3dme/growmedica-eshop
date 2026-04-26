<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Services\MistralClient;

class MistralController {
    private $model;
    private $mistralClient;

    public function __construct(ProductModel $model, MistralClient $mistralClient) {
        $this->model = $model;
        $this->mistralClient = $mistralClient;
    }

    public function chat() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            $userMessage = $input['message'] ?? '';

            $products = $this->model->getAllProducts();
            $context = "Si strategický biznis asistent Mistral AI pre administráciu Growmedica.sk.\n";
            $context .= "Tvojou úlohou je pomáhať majiteľovi s analýzou zásob a predaja.\n\n";
            $context .= "Stav skladu:\n";
            foreach ($products as $p) {
                $context .= "- {$p['name']}: {$p['stock']} ks na sklade.\n";
            }
            $context .= "\nOdpovedaj analyticky, navrhuj naskladnenie ak je zásob málo a buď stručný.";

            $fullPrompt = $context . "\n\nAdmin: " . $userMessage;
            $response = $this->mistralClient->sendToGroq($fullPrompt);

            $botResponse = $response['choices'][0]['message']['content'] ?? 'Chyba v komunikácii s Mistral AI.';
            
            if (ob_get_length()) ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode(['response' => $botResponse]);
            exit;
        }
    }
}
