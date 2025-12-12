<?php
session_start();
include("config/db.php");

// Lấy thông tin sản phẩm từ URL
$id = isset($_GET['id']) ? $_GET['id'] : '';
$title = isset($_GET['title']) ? $_GET['title'] : '';
$price = isset($_GET['price']) ? $_GET['price'] : '';
$image = isset($_GET['image']) ? $_GET['image'] : '';

if ($id != '' && $title != '' && $price != '') {
    // Nếu chưa có giỏ hàng, tạo mới
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Kiểm tra nếu sản phẩm đã có trong giỏ hàng thì tăng số lượng
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['quantity'] += 1;
            $found = true;
            break;
        }
    }

    // Nếu chưa có sản phẩm này thì thêm mới
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $id,
            'title' => $title,
            'price' => $price,
            'image' => $image,
            'quantity' => 1
        ];
    }
}

// Quay về giỏ hàng
header("Location: cart.php");
exit();
