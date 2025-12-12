<?php
session_start();
require 'db.php'; // Kết nối database

// Nếu giỏ hàng trống → quay về cart
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit;
}

// Nếu không phải POST → chặn
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

// Giỏ hàng
$cart = $_SESSION['cart'];

// Nhận thông tin giao hàng từ form cart.php
$fullname = $_POST['fullname'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$note = $_POST['note'] ?? '';
$payment_method = $_POST['payment'] ?? 'cod';

// Validate
if ($fullname == '' || $phone == '' || $address == '') {
    die("Thiếu thông tin giao hàng!");
}

// Tính tổng đơn hàng
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Lấy user ID nếu có đăng nhập
$user_id = $_SESSION['user_id'] ?? null;

// -----------------------------------------------------------
// 1) Tạo đơn hàng
// -----------------------------------------------------------
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'pending')");
$stmt->execute([$user_id, $total]);

$order_id = $conn->lastInsertId();

// -----------------------------------------------------------
// 2) Lưu từng sản phẩm vào order_items
// -----------------------------------------------------------
$stmt_items = $conn->prepare("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)");

foreach ($cart as $book_id => $item) {
    $stmt_items->execute([
        $order_id,
        $book_id,
        $item['quantity'],
        $item['price']
    ]);
}

// -----------------------------------------------------------
// 3) Lưu thông tin giao hàng vào bảng order_shipping
// -----------------------------------------------------------
$stmt_shipping = $conn->prepare("
    INSERT INTO order_shipping (order_id, fullname, phone, address, note, payment_method)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt_shipping->execute([
    $order_id,
    $fullname,
    $phone,
    $address,
    $note,
    $payment_method
]);

// -----------------------------------------------------------
// 4) Xóa giỏ hàng
// -----------------------------------------------------------
unset($_SESSION['cart']);

// -----------------------------------------------------------
// 5) Chuyển sang trang đặt hàng thành công
// -----------------------------------------------------------
header("Location: success.php?order_id=" . $order_id);
exit;
