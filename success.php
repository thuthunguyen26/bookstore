<?php
session_start();
require 'db.php';

// Lấy id đơn hàng
if (!isset($_GET['order_id'])) {
    die("Không tìm thấy mã đơn hàng!");
}

$order_id = $_GET['order_id'];

// ---------------- LẤY THÔNG TIN ĐƠN HÀNG ----------------
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Đơn hàng không tồn tại!");
}

// ---------------- LẤY THÔNG TIN SẢN PHẨM ----------------
$stmt_items = $conn->prepare("
    SELECT oi.*, b.title, b.image 
    FROM order_items oi
    JOIN books b ON oi.book_id = b.id
    WHERE order_id = ?
");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// ---------------- LẤY THÔNG TIN GIAO HÀNG ----------------
$stmt_ship = $conn->prepare("SELECT * FROM order_shipping WHERE order_id = ?");
$stmt_ship->execute([$order_id]);
$shipping = $stmt_ship->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>
    <style>
        body {
            font-family: Arial;
            background: #f6f6f6;
            padding: 40px;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 650px;
            margin: auto;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #27ae60;
            text-align: center;
        }

        .info {
            margin: 15px 0;
            line-height: 1.6;
        }

        .product {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
            display: flex;
            align-items: center;
        }

        .product img {
            width: 60px;
            height: 80px;
            margin-right: 15px;
            object-fit: cover;
            border-radius: 5px;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            color: #d35400;
        }

        a.btn {
            display: block;
            margin-top: 25px;
            background: #1abc9c;
            color: white;
            padding: 12px;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>🎉 Đặt hàng thành công!</h2>

        <div class="info">
            <b>Mã đơn hàng:</b> #<?php echo $order_id; ?><br>
            <b>Ngày tạo:</b> <?php echo $order['created_at']; ?><br>
            <b>Phương thức thanh toán:</b> <?php echo htmlspecialchars($shipping['payment_method']); ?>
        </div>

        <h3>🧾 Thông tin giao hàng</h3>
        <div class="info">
            <b>Họ tên:</b> <?php echo htmlspecialchars($shipping['fullname']); ?><br>
            <b>Số điện thoại:</b> <?php echo htmlspecialchars($shipping['phone']); ?><br>
            <b>Địa chỉ:</b> <?php echo htmlspecialchars($shipping['address']); ?><br>
            <?php if ($shipping['note'] != ""): ?>
                <b>Ghi chú:</b> <?php echo htmlspecialchars($shipping['note']); ?>
            <?php endif; ?>
        </div>

        <h3>📚 Sản phẩm đã đặt</h3>
        <?php foreach ($items as $item): ?>
            <div class="product">
                <img src="images/<?php echo $item['image']; ?>">
                <div>
                    <b><?php echo $item['title']; ?></b><br>
                    Số lượng: <?php echo $item['quantity']; ?><br>
                    Giá: <?php echo number_format($item['price'], 0); ?> VND
                </div>
            </div>
        <?php endforeach; ?>

        <p class="total">Tổng tiền: <?php echo number_format($order['total_price'], 0); ?> VND</p>

        <a href="index.php" class="btn">🏠 Về trang chủ</a>
    </div>
</body>

</html>