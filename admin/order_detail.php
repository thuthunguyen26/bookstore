<?php
require '../db.php';

$order_id = intval($_GET['id']);

// Lấy thông tin đơn hàng
$stmt = $conn->prepare("
    SELECT 
        o.*, 
        u.username,
        s.fullname,
        s.phone,
        s.address,
        s.payment_method
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    LEFT JOIN order_shipping s ON o.id = s.order_id
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "Đơn hàng không tồn tại.";
    exit;
}

// Lấy danh sách sách trong đơn
$stmt = $conn->prepare("
    SELECT oi.*, b.title 
    FROM order_items oi
    LEFT JOIN books b ON oi.book_id = b.id
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tính tổng tiền thực tế
$total_amount = 0;
foreach ($items as $item) {
    $total_amount += $item['quantity'] * $item['price'];
}

// Hiển thị chi tiết
echo "<h4>Thông tin khách hàng</h4>";
echo "<p>
<strong>Tên khách:</strong> " . htmlspecialchars($order['fullname'] ?? $order['username'] ?? 'N/A') . "<br>
<strong>Điện thoại:</strong> " . htmlspecialchars($order['phone'] ?? 'N/A') . "<br>
<strong>Địa chỉ:</strong> " . htmlspecialchars($order['address'] ?? 'N/A') . "<br>
<strong>Phương thức thanh toán:</strong> " . htmlspecialchars($order['payment_method'] ?? 'N/A') . "<br>
<strong>Trạng thái:</strong> " . ucfirst($order['status'] ?? 'N/A') . "<br>
<strong>Ngày đặt:</strong> " . ($order['created_at'] ?? 'N/A') . "
</p>";

echo "<h4>Danh sách sản phẩm</h4>";
if (count($items) == 0) {
    echo "<p>Đơn hàng không có sản phẩm.</p>";
} else {
    echo "<table border='1' cellspacing='0' cellpadding='5' style='width:100%; border-collapse:collapse;'>";
    echo "<tr><th>Sách</th><th>Số lượng</th><th>Giá</th><th>Thành tiền</th></tr>";
    foreach ($items as $item) {
        $item_total = $item['quantity'] * $item['price'];
        echo "<tr>
            <td>" . htmlspecialchars($item['title']) . "</td>
            <td>{$item['quantity']}</td>
            <td>" . number_format($item['price']) . "₫</td>
            <td>" . number_format($item_total) . "₫</td>
        </tr>";
    }
    echo "<tr>
            <td colspan='3' style='text-align:right; font-weight:bold;'>Tổng tiền:</td>
            <td>" . number_format($total_amount) . "₫</td>
        </tr>";
    echo "</table>";
}
