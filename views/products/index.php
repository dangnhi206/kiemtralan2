<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Danh sách sản phẩm</h4>
    <a href="index.php?action=cart" class="btn btn-outline-orange btn-sm">
        Xem giỏ hàng &rarr;
    </a>
</div>

<div class="row g-3">
    <?php foreach ($products as $product): ?>
        <div class="col-md-6 col-lg-3">
            <div class="card card-clean product-card h-100">
                <div class="card-body d-flex flex-column p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Mã #<?= $product['id'] ?></span>
                        <span class="badge bg-light text-secondary border">Kho: <?= $product['quantity'] ?></span>
                    </div>
                    <h6 class="card-title fw-bold text-dark mb-3"><?= htmlspecialchars($product['name']) ?></h6>
                    <p class="fs-5 fw-bold text-orange mt-auto mb-3">
                        <?= number_format($product['price'], 0, ',', '.') ?> đ
                    </p>
                    <a href="index.php?action=add_to_cart&id=<?= $product['id'] ?>" class="btn btn-orange w-100">
                        + Thêm vào giỏ
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
