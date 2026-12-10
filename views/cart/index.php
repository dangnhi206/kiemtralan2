<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-clean">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Giỏ hàng của bạn</h5>
                <a href="index.php?action=products" class="btn btn-outline-secondary btn-sm">
                    &larr; Tiếp tục mua hàng
                </a>
            </div>
            <div class="card-body p-4">
                <?php if (empty($cart)): ?>
                    <div class="text-center py-5">
                        <p class="text-muted mb-3">Giỏ hàng hiện đang trống.</p>
                        <a href="index.php?action=products" class="btn btn-orange px-4">
                            Chọn sản phẩm
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tên sản phẩm</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Thành tiền</th>
                                    <th class="text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $stt = 1;
                                $grandTotal = 0;
                                foreach ($cart as $item): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $grandTotal += $subtotal;
                                ?>
                                    <tr>
                                        <td class="text-muted"><?= $stt++ ?></td>
                                        <td class="fw-medium"><?= htmlspecialchars($item['name']) ?></td>
                                        <td class="text-end text-muted"><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
                                        <td class="text-center">
                                            <span class="badge bg-orange-soft border px-3 py-1" style="border-color: #fed7aa !important;">
                                                <?= $item['quantity'] ?>
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold text-orange">
                                            <?= number_format($subtotal, 0, ',', '.') ?> đ
                                        </td>
                                        <td class="text-center">
                                            <a href="index.php?action=remove_from_cart&id=<?= $item['id'] ?>" 
                                               class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                                                Xóa
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="bg-orange-soft">
                                    <td colspan="4" class="text-end fw-bold text-dark py-3">Tổng tiền giỏ hàng:</td>
                                    <td class="text-end fw-bold fs-5 text-orange py-3">
                                        <?= number_format($grandTotal, 0, ',', '.') ?> đ
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-clean">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h5 class="mb-0 fw-bold">Thông tin đặt hàng</h5>
            </div>
            <div class="card-body p-4">
                <form action="index.php?action=checkout" method="POST">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label fw-medium">Tên khách hàng <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" 
                               placeholder="Nhập họ tên người nhận..." required <?= empty($cart) ? 'disabled' : '' ?>>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
                        <span class="fw-medium">Tổng thanh toán:</span>
                        <span class="fw-bold fs-4 text-orange">
                            <?= number_format($grandTotal ?? 0, 0, ',', '.') ?> đ
                        </span>
                    </div>

                    <button type="submit" class="btn btn-orange w-100 py-2" <?= empty($cart) ? 'disabled' : '' ?>>
                        Xác nhận đặt hàng
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($orders)): ?>
<div class="card card-clean mt-4">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Đơn hàng đã lưu (Bảng <code>orders</code>)</h6>
        <span class="badge bg-light text-dark border"><?= count($orders) ?> đơn</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Mã ĐH</th>
                        <th>Tên khách hàng</th>
                        <th class="text-end">Tổng tiền</th>
                        <th class="text-end pe-4">Thời gian đặt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="ps-4 fw-bold">#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td class="text-end fw-bold text-orange"><?= number_format($order['total_amount'], 0, ',', '.') ?> đ</td>
                            <td class="text-end pe-4 text-muted small"><?= $order['created_at'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
