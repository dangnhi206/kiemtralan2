<?php
require_once __DIR__ . '/../config/database.php';

class Order {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function create($customerName, $totalAmount) {
        $sql = "INSERT INTO orders (customer_name, total_amount) VALUES (:customer_name, :total_amount)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':customer_name' => $customerName,
            ':total_amount'  => $totalAmount
        ]);
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM orders ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
