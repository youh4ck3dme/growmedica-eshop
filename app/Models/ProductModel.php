<?php
namespace App\Models;

use PDO;

class ProductModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAllProducts() {
        $stmt = $this->db->query("SELECT * FROM products ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addProduct($name, $description, $price, $stock) {
        $stmt = $this->db->prepare("INSERT INTO products (name, description, price, stock) VALUES (:name, :description, :price, :stock)");
        return $stmt->execute([
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock
        ]);
    }
}
