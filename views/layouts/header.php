<?php
$totalItems = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $totalItems += $item['quantity'];
    }
}
$currentAction = $_GET['action'] ?? 'products';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - PHP MVC & PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-orange: #f97316;
            --brand-orange-hover: #ea580c;
            --brand-orange-soft: #fff7ed;
            --brand-orange-border: #fed7aa;
        }
        body {
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar-clean {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .text-orange {
            color: var(--brand-orange) !important;
        }
        .bg-orange-soft {
            background-color: var(--brand-orange-soft) !important;
            color: var(--brand-orange-hover) !important;
        }
        .btn-orange {
            background-color: var(--brand-orange);
            border-color: var(--brand-orange);
            color: #ffffff;
            font-weight: 600;
        }
        .btn-orange:hover, .btn-orange:focus {
            background-color: var(--brand-orange-hover);
            border-color: var(--brand-orange-hover);
            color: #ffffff;
        }
        .btn-orange:disabled {
            background-color: #fdba74;
            border-color: #fdba74;
            color: #ffffff;
        }
        .btn-outline-orange {
            color: var(--brand-orange);
            border-color: var(--brand-orange);
            background-color: #ffffff;
            font-weight: 500;
        }
        .btn-outline-orange:hover {
            background-color: var(--brand-orange-soft);
            color: var(--brand-orange-hover);
            border-color: var(--brand-orange-hover);
        }
        .card-clean {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }
        .product-card {
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .product-card:hover {
            border-color: var(--brand-orange);
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.1);
        }
        .form-control:focus {
            border-color: var(--brand-orange);
            box-shadow: 0 0 0 0.2rem rgba(249, 115, 22, 0.2);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-clean py-3 mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2" href="index.php?action=products">
            <i class="bi bi-shop text-orange fs-4"></i>
            <span>TECH<span class="text-orange">SHOP</span></span>
        </a>
        <div class="d-flex gap-2">
            <a href="index.php?action=products" class="btn btn-sm px-3 <?= $currentAction === 'products' ? 'btn-orange' : 'btn-outline-secondary' ?>">
                Sản phẩm
            </a>
            <a href="index.php?action=cart" class="btn btn-sm px-3 <?= $currentAction === 'cart' ? 'btn-orange' : 'btn-outline-orange' ?>">
                <i class="bi bi-cart3 me-1"></i> Giỏ hàng
                <span class="badge bg-dark text-white ms-1"><?= $totalItems ?></span>
            </a>
        </div>
    </div>
</nav>

<main class="container flex-grow-1">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_warning'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?= $_SESSION['flash_warning']; unset($_SESSION['flash_warning']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_danger'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['flash_danger']; unset($_SESSION['flash_danger']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
