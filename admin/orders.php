<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require '../db.php';

// Xử lý cập nhật trạng thái hoặc xóa
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] === 'complete') {
        $stmt = $conn->prepare("UPDATE orders SET status='completed' WHERE id=?");
        $stmt->execute([$id]);
    } elseif ($_GET['action'] === 'delete') {
        $conn->prepare("DELETE FROM order_items WHERE order_id=?")->execute([$id]);
        $conn->prepare("DELETE FROM order_shipping WHERE order_id=?")->execute([$id]);
        $conn->prepare("DELETE FROM orders WHERE id=?")->execute([$id]);
    }
    header('Location: orders.php');
    exit;
}

// Tìm kiếm
$search_user = $_GET['search_user'] ?? '';
$search_status = $_GET['search_status'] ?? '';

$where = [];
$params = [];

if ($search_user) {
    $where[] = "u.username LIKE ?";
    $params[] = "%$search_user%";
}
if ($search_status) {
    $where[] = "o.status = ?";
    $params[] = $search_status;
}

$where_sql = '';
if (count($where) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}

// Lấy danh sách đơn hàng cùng tên khách
$stmt = $conn->prepare("
    SELECT 
        o.*, 
        u.username,
        (SELECT fullname FROM order_shipping s WHERE s.order_id=o.id LIMIT 1) AS fullname,
        (SELECT phone FROM order_shipping s WHERE s.order_id=o.id LIMIT 1) AS phone,
        (SELECT address FROM order_shipping s WHERE s.order_id=o.id LIMIT 1) AS address,
        (SELECT payment_method FROM order_shipping s WHERE s.order_id=o.id LIMIT 1) AS payment_method
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    $where_sql
    ORDER BY o.created_at DESC
");
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            display: flex;
            background: #f4f4f4;
        }

        .sidebar {
            width: 220px;
            background: #2c3e50;
            height: 100vh;
            padding-top: 20px;
            position: fixed;
        }

        .sidebar h2 {
            color: #fff;
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #1abc9c;
        }

        .main {
            margin-left: 220px;
            padding: 25px;
            width: calc(100% - 220px);
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #2c3e50;
            color: #fff;
        }

        .flex-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        #searchForm input,
        #searchForm select {
            padding: 5px;
            margin-right: 5px;
        }

        #searchForm button {
            background: #3498db;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        .status-completed {
            color: green;
            font-weight: bold;
        }

        .status-pending {
            color: red;
            font-weight: bold;
        }

        a.btn {
            padding: 3px 8px;
            margin-right: 3px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 13px;
        }

        a.complete {
            background: green;
            color: #fff;
        }

        a.delete {
            background: red;
            color: #fff;
        }

        a.detail {
            background: #3498db;
            color: #fff;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 5px;
            width: 80%;
            max-width: 600px;
        }

        .close {
            color: red;
            float: right;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
        }

        .modal table {
            width: 100%;
            margin-top: 10px;
        }

        .modal th {
            background: #2c3e50;
            color: #fff;
        }

        .order-detail-title {
            color: red;
            /* Màu chữ đỏ */
            text-align: center;
            /* Canh giữa */
            font-size: 28px;
            /* Kích thước chữ lớn */
            margin-bottom: 10px;
            /* Khoảng cách dưới */
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>📚 ADMIN</h2>
        <a href="books.php">📘 Quản lý sách</a>
        <a href="categories.php">📂 Quản lý danh mục</a>
        <a href="orders.php">📦 Quản lý đơn hàng</a>
        <a href="news.php">📰 Quản lý tin tức</a>

        <a href="../logout.php">🚪 Đăng xuất</a>
    </div>

    <div class="main">
        <h2>Quản lý đơn hàng</h2>

        <div class="flex-container">
            <form id="searchForm" method="get" style="display:flex; align-items:center;">
                <input type="text" name="search_user" placeholder="Tên khách hàng..." value="<?php echo htmlspecialchars($search_user); ?>">
                <select name="search_status">
                    <option value="">Trạng thái</option>
                    <option value="pending" <?php if ($search_status == 'pending') echo 'selected'; ?>>Chờ xử lý</option>
                    <option value="completed" <?php if ($search_status == 'completed') echo 'selected'; ?>>Hoàn tất</option>
                </select>
                <button type="submit">🔍 Tìm kiếm</button>
            </form>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Ngày đặt</th>
                <th>Thông tin giao hàng</th>
                <th>Thao tác</th>
            </tr>

            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['username'] ?: $order['fullname']); ?></td>
                    <td><?php echo number_format($order['total_price']); ?>₫</td>
                    <td class="status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></td>
                    <td><?php echo $order['created_at']; ?></td>
                    <td>
                        <strong>Tên:</strong> <?php echo htmlspecialchars($order['fullname'] ?? ''); ?><br>
                        <strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone'] ?? ''); ?><br>
                        <strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['address'] ?? ''); ?><br>
                        <strong>Thanh toán:</strong> <?php echo htmlspecialchars($order['payment_method'] ?? ''); ?>
                    </td>
                    <td>
                        <?php if ($order['status'] == 'pending'): ?>
                            <a href="?action=complete&id=<?php echo $order['id']; ?>" class="btn complete" onclick="return confirm('Xác nhận hoàn tất đơn hàng này?')">Hoàn tất</a>
                        <?php endif; ?>
                        <button class="btn delete" type="button" onclick="openDeleteModal(<?php echo $order['id']; ?>)">Xóa</button>
                        <a href="javascript:void(0);" class="btn detail" onclick="openModal(<?php echo $order['id']; ?>)">Xem chi tiết</a>
                    </td>

                    <!-- Modal xóa đơn hàng -->
                    <div id="deleteModal<?php echo $order['id']; ?>" class="delete-modal">
                        <div class="delete-modal-content">
                            <p>Bạn có chắc muốn xóa đơn hàng <strong>#<?php echo $order['id']; ?></strong>?</p>
                            <form method="get" action="orders.php">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                                <button type="submit" class="btn delete">Xác nhận</button>
                                <button type="button" class="btn" onclick="closeDeleteModal(<?php echo $order['id']; ?>)">Hủy</button>
                            </form>
                        </div>
                    </div>
                    <style>
                        .delete-modal {
                            display: none;
                            position: fixed;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 100%;
                            background-color: rgba(0, 0, 0, 0.5);
                            justify-content: center;
                            align-items: center;
                            z-index: 1000;
                        }

                        .delete-modal-content {
                            background: #fff;
                            padding: 20px 30px;
                            border-radius: 8px;
                            min-width: 300px;
                            text-align: center;
                            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
                        }

                        .btn {
                            padding: 6px 12px;
                            margin: 5px;
                            border: none;
                            border-radius: 4px;
                            cursor: pointer;
                        }

                        .btn.delete {
                            background-color: #e74c3c;
                            color: #fff;
                        }
                    </style>

                    <script>
                        function openDeleteModal(id) {
                            document.getElementById('deleteModal' + id).style.display = 'flex';
                        }

                        function closeDeleteModal(id) {
                            document.getElementById('deleteModal' + id).style.display = 'none';
                        }
                    </script>

                </tr>
            <?php endforeach; ?>
        </table>

        <!-- Modal -->
        <div id="orderModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2 class="order-detail-title">Chi tiết đơn hàng</h2>

                <div id="modalBody">Loading...</div>
            </div>
        </div>

    </div>

    <script>
        // Mở modal
        function openModal(orderId) {
            document.getElementById('orderModal').style.display = 'block';
            fetch('order_detail.php?id=' + orderId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modalBody').innerHTML = data;
                });
        }

        // Đóng modal
        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }

        // Đóng khi click ra ngoài modal
        window.onclick = function(event) {
            if (event.target == document.getElementById('orderModal')) {
                closeModal();
            }
        }
    </script>
</body>

</html>