<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';

class CartController {
    public function index() {
        $cart = $_SESSION['cart'] ?? [];
        $orderModel = new Order();
        $orders = $orderModel->getAll();
        require_once __DIR__ . '/../views/cart/index.php';
    }

    public function add() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $productModel = new Product();
            $product = $productModel->getById($id);

            if ($product) {
                if (!isset($_SESSION['cart'])) {
                    $_SESSION['cart'] = [];
                }

                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity'] += 1;
                } else {
                    $_SESSION['cart'][$id] = [
                        'id'       => $product['id'],
                        'name'     => $product['name'],
                        'price'    => (float)$product['price'],
                        'quantity' => 1
                    ];
                }
                $_SESSION['flash_success'] = "Đã thêm <strong>" . htmlspecialchars($product['name']) . "</strong> vào giỏ hàng!";
            }
        }
        header("Location: index.php?action=products");
        exit;
    }

    public function remove() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            $removedName = $_SESSION['cart'][$id]['name'];
            unset($_SESSION['cart'][$id]);
            $_SESSION['flash_warning'] = "Đã xóa <strong>" . htmlspecialchars($removedName) . "</strong> khỏi giỏ hàng.";
        }
        header("Location: index.php?action=cart");
        exit;
    }

    public function checkout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customerName = trim($_POST['customer_name'] ?? '');
            $cart = $_SESSION['cart'] ?? [];

            if (empty($cart)) {
                $_SESSION['flash_danger'] = "Giỏ hàng đang trống, không thể đặt hàng!";
                header("Location: index.php?action=cart");
                exit;
            }

            if ($customerName === '') {
                $_SESSION['flash_danger'] = "Vui lòng nhập họ tên khách hàng!";
                header("Location: index.php?action=cart");
                exit;
            }

            $totalAmount = 0;
            foreach ($cart as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            $orderModel = new Order();
            $isCreated = $orderModel->create($customerName, $totalAmount);

            if ($isCreated) {
                unset($_SESSION['cart']);
                $_SESSION['flash_success'] = "Đặt hàng thành công! Cảm ơn <strong>" . htmlspecialchars($customerName) . "</strong> đã mua sắm (Tổng đơn: " . number_format($totalAmount, 0, ',', '.') . " đ).";
            } else {
                $_SESSION['flash_danger'] = "Có lỗi xảy ra khi lưu đơn hàng!";
            }
        }
        header("Location: index.php?action=cart");
        exit;
    }
}
