<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Services\ERPService;
use PDO;

class AdminController {
    private $model;

    public function __construct(ProductModel $model) {
        $this->model = $model;
    }

    public function index() {
        global $db, $base_url;
        $erp = new ERPService();
        $page = $_GET['page'] ?? 'dashboard';
        
        // Spoločné dáta
        $products = $this->model->getAllProducts();
        $totalSales = $db->query("SELECT SUM(total_price) FROM orders")->fetchColumn() ?: 0;
        $ordersCount = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn() ?: 0;
        
        $stats = [
            'total_sales' => number_format($totalSales, 2, ',', ' ') . ' €',
            'orders_count' => $ordersCount,
            'low_stock' => $this->getLowStockCount(),
            'ai_automated' => '94%'
        ];

        // Špecifické dáta pre stránky
        switch ($page) {
            case 'orders':
                $orders = $db->query("SELECT o.*, p.name as product_name FROM orders o JOIN products p ON o.product_id = p.id ORDER BY o.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
                include __DIR__ . '/../Views/admin/orders.php';
                break;
            case 'stock':
                include __DIR__ . '/../Views/admin/stock.php';
                break;
            case 'settings':
                include __DIR__ . '/../Views/admin/settings.php';
                break;
            default:
                $erpStatus = $erp->getSystemHealth();
                $insights = [
                    'Dopyt po Magnesium Complex vzrástol o 20%.',
                    'Skladové zásoby Collagen Beauty sú kritické.',
                    'Priemerná marža sa drží na úrovni 35%.'
                ];
                $recentOrders = $db->query("SELECT o.*, p.name as product_name FROM orders o JOIN products p ON o.product_id = p.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                include __DIR__ . '/../Views/admin/dashboard.php';
        }
    }

    public function agentDashboard() {
        $db = \App\Models\Database::getInstance()->getConnection();
        
        // Fetch recent HITL escalations (simulated by checking rate_limits table)
        $stmt = $db->query("SELECT user_id, action as message, timestamp FROM rate_limits WHERE action = 'HITL_ESC' ORDER BY timestamp DESC LIMIT 10");
        $escalations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include __DIR__ . '/../Views/admin/agent.php';
    }

    private function getLowStockCount() {
        $products = $this->model->getAllProducts();
        $count = 0;
        foreach ($products as $p) {
            if ($p['stock'] < 10) $count++;
        }
        return $count;
    }
}
