<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            display: flex;
            background: #f4f4f4;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            background: #2c3e50;
            height: 100vh;
            padding-top: 20px;
            position: fixed;
            left: 0;
            top: 0;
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

        /* MAIN CONTENT */
        .main {
            margin-left: 220px;
            padding: 25px;
            width: calc(100% - 220px);
        }

        .main h2 {
            margin-bottom: 10px;
            color: #27ae60;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>📚 ADMIN</h2>

        <a href="books.php">📘 Quản lý sách</a>
        <a href="categories.php">📂 Quản lý danh mục</a>
        <a href="orders.php">📦 Quản lý đơn hàng</a>
        <a href="news.php">📰 Quản lý tin tức</a>
        <a href="../logout.php">🚪 Đăng xuất</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <h2>Xin chào Admin <?php echo $_SESSION['user_name']; ?> 👋</h2>
        <p>Chọn chức năng từ menu bên trái.</p>
    </div>

</body>

</html>