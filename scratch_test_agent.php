<?php
require_once __DIR__ . '/bootstrap.php';

use App\Services\AI\AgentOrchestrator;

// Mock Mistral API Key if it's the default one
if ($GLOBALS['mistral_api_key'] === 'Tvoj_Mistral_API_Key') {
    echo "Warning: Using placeholder API key. LLM calls will likely fail.\n";
}

$orchestrator = new AgentOrchestrator();

echo "--- Test 1: Stock Query ---\n";
$response = $orchestrator->handleUserMessage(0, "Máte na sklade CBD olej?");
print_r($response);

echo "\n--- Test 2: Order Status ---\n";
$response = $orchestrator->handleUserMessage(0, "V akom stave je objednávka číslo 2?");
print_r($response);

echo "\n--- Test 3: Shipping Price ---\n";
$response = $orchestrator->handleUserMessage(0, "Koľko stojí poštovné?");
print_r($response);

echo "\n--- Test 4: Tracking ---\n";
$response = $orchestrator->handleUserMessage(0, "Kde je môj balík?");
print_r($response);
