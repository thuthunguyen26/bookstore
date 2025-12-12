<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require '../db.php';

// Xử lý thêm danh mục
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);
    header("Location: categories.php");
    exit;
}

// Xử lý xóa danh mục
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$id]);
    header("Location: categories.php");
    exit;
}

// Tìm kiếm
$search_name = $_GET['search_name'] ?? '';
$where = '';
$params = [];
if ($search_name) {
    $where = " WHERE name LIKE ?";
    $params[] = "%$search_name%";
}

// Lấy danh sách danh mục
$stmt = $conn->prepare("SELECT * FROM categories $where");
$stmt->execute($params);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý danh mục</title>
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
        }

        th {
            background: #2c3e50;
            color: #fff;
        }

        form {
            margin-top: 10px;
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            display: none;
        }

        form input {
            padding: 5px;
            margin: 5px;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .edit {
            background: #f1c40f;
            color: #fff;
        }

        .delete {
            background: #e74c3c;
            color: #fff;
        }

        #addFormBtn {
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        #searchForm input {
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

        .flex-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
    </style>
    <script>
        function toggleForm() {
            var form = document.getElementById('addForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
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
        <h2>Quản lý danh mục</h2>

        <!-- Nút tìm kiếm bên trái, thêm danh mục bên phải -->
        <div class="flex-container">
            <form id="searchForm" method="get" style="display:flex; align-items:center;">
                <input type="text" name="search_name" placeholder="Tên danh mục..." value="<?php echo htmlspecialchars($search_name); ?>">
                <button type="submit">🔍 Tìm kiếm</button>
            </form>

            <button id="addFormBtn" onclick="toggleForm()">➕ Thêm danh mục</button>
        </div>

        <!-- Form thêm danh mục -->
        <form id="addForm" method="post">
            <h3>Thêm danh mục mới</h3>
            <input type="text" name="name" placeholder="Tên danh mục" required>
            <button type="submit" name="add">Thêm</button>
        </form>

        <!-- Bảng danh sách danh mục -->
        <table>
            <tr>
                <th>ID</th>
                <th>Tên danh mục</th>
                <th>Hành động</th>
            </tr>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td>
                        <a class="btn edit" href="edit_category.php?id=<?php echo $cat['id']; ?>">Sửa</a>
                        <button class="btn delete" type="button" onclick="openDeleteModal(<?php echo $cat['id']; ?>)">Xóa</button>
                    </td>

                    <!-- Modal xóa: đặt bên ngoài table, ví dụ cuối body -->
                    <div id="deleteModal<?php echo $cat['id']; ?>" class="delete-modal">
                        <div class="delete-modal-content">
                            <p>Bạn có chắc muốn xóa <strong><?php echo htmlspecialchars($cat['name']); ?></strong>?</p>
                            <form method="get" action="categories.php">
                                <input type="hidden" name="delete" value="<?php echo $cat['id']; ?>">
                                <button type="submit" class="btn delete">Xác nhận</button>
                                <button type="button" class="btn" onclick="closeDeleteModal(<?php echo $cat['id']; ?>)">Hủy</button>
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

    </div>
</body>

</html>