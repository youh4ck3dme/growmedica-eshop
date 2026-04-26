<?php
require_once __DIR__ . '/../bootstrap.php';

use App\Models\ProductModel;
use App\Services\MistralClient;
use App\Controllers\ProductController;
use App\Controllers\ChatController;
use App\Controllers\AdminController;
use App\Controllers\MistralController;
use App\Controllers\AuthController;

$action = $_GET['action'] ?? 'index';

try {
    // Ak ide o chat alebo súhlas, vypneme zobrazovanie chýb, aby sme nepokazili JSON
    if (in_array($action, ['chat', 'admin_chat', 'grant_consent'])) {
        ini_set('display_errors', 0);
        ob_start();
    }

    $db = new PDO($db_dsn, $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $model = new ProductModel($db);
    $mistralClient = new MistralClient($mistral_api_key);
    $controller = new ProductController($model, $mistralClient);
    $chatController = new ChatController($model);
    $adminController = new AdminController($model);
    $mistralController = new MistralController($model, $mistralClient);
    $authController = new AuthController($db);

    switch ($action) {
        case 'index':
            $controller->index();
            break;
        case 'show':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $controller->show($id);
            }
            break;
        case 'generate_ai':
            $controller->sendToMistral();
            break;
        case 'store':
            AuthController::check();
            $controller->store();
            break;
        case 'buy':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $db->prepare("INSERT INTO orders (product_id, customer_name, total_price) SELECT id, 'Návštevník', price FROM products WHERE id = ?")->execute([$id]);
                header('Location: index.php?action=index&ordered=1');
            }
            break;
        case 'chat':
            $chatController->chat();
            break;
        case 'grant_consent':
            $chatController->grantConsent();
            break;
        case 'admin':
            AuthController::check();
            $adminController->index();
            break;
        case 'admin_agent':
            AuthController::check();
            $adminController->agentDashboard();
            break;
        case 'admin_chat':
            AuthController::check();
            $mistralController->chat();
            break;
        case 'login':
            $authController->login();
            break;
        case 'logout':
            $authController->logout();
            break;
        default:
            $controller->index();
    }
} catch (PDOException $e) {
    if (in_array($action, ['chat', 'admin_chat', 'grant_consent'])) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Chyba databázy: ' . $e->getMessage()]);
        exit;
    }
    die("Chyba pripojenia k databáze: " . $e->getMessage());
}
