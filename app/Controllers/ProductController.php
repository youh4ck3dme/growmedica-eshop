<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Services\MistralClient;

class ProductController {
    private $model;
    private $mistralClient;

    public function __construct(ProductModel $model, MistralClient $mistralClient) {
        $this->model = $model;
        $this->mistralClient = $mistralClient;
    }

    public function index() {
        global $base_url;
        $products = $this->model->getAllProducts();
        include __DIR__ . '/../Views/products.php';
    }

    public function show($id) {
        global $base_url;
        $product = $this->model->getProductById($id);
        if (!$product) {
            header('Location: ' . $base_url . '/index.php?action=index');
            exit;
        }
        include __DIR__ . '/../Views/product.php';
    }

    public function store() {
        global $base_url;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? 0;
            $stock = $_POST['stock'] ?? 0;

            if ($this->model->addProduct($name, $description, $price, $stock)) {
                header('Location: ' . $base_url . '/index.php?action=index');
                exit;
            }
        }

        include __DIR__ . '/../Views/add_product.php';
    }

    public function sendToMistral() {
        global $base_url;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
            $productId = $_POST['product_id'];
            $product = $this->model->getProductById($productId);

            if ($product) {
                $prompt = "Generate a professional marketing description for the following product: Name: {$product['name']}, Current Description: {$product['description']}, Price: {$product['price']} EUR. Return ONLY the text of the description.";
                $response = $this->mistralClient->sendToGroq($prompt);

                // Extract content from Mistral response
                $mistralText = $response['choices'][0]['message']['content'] ?? 'No response from Mistral';

                // Save Mistral response to database
                $this->saveMistralResponse($productId, $mistralText);

                // Redirect back to product page
                header('Location: ' . $base_url . '/index.php?action=show&id=' . $productId);
                exit;
            }
        }

        header('Location: ' . $base_url . '/index.php?action=index');
        exit;
    }

    private function saveMistralResponse($productId, $response) {
        global $db;
        $stmt = $db->prepare("UPDATE products SET mistral_response = :response WHERE id = :id");
        $stmt->execute([
            'response' => $response,
            'id' => $productId
        ]);
    }
}
