<?php
session_start();

require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CartController.php';

$action = $_GET['action'] ?? 'products';

switch ($action) {
    case 'products':
        (new ProductController())->index();
        break;
    case 'add_to_cart':
        (new CartController())->add();
        break;
    case 'cart':
        (new CartController())->index();
        break;
    case 'remove_from_cart':
        (new CartController())->remove();
        break;
    case 'checkout':
        (new CartController())->checkout();
        break;
    default:
        (new ProductController())->index();
        break;
}
