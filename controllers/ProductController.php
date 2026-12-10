<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    public function index() {
        $productModel = new Product();
        $products = $productModel->getAll();
        require_once __DIR__ . '/../views/products/index.php';
    }
}
