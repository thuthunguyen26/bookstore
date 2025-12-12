<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require '../db.php';

// Lấy ID danh mục cần sửa
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: categories.php');
    exit;
}

// Lấy thông tin danh mục hiện tại
$stmt = $conn->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$category) {
    header('Location: categories.php');
    exit;
}

// Xử lý submit form sửa
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
    $stmt->execute([$name, $id]);
    header("Location: categories.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Sửa danh mục</title>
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

        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
        }

        form input {
            padding: 8px;
            margin: 10px 0;
            width: 100%;
            box-sizing: border-box;
        }

        form button {
            padding: 8px 16px;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        form button.cancel {
            background: #e74c3c;
            margin-left: 10px;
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
        <h2>Sửa danh mục</h2>

        <form method="post">
            <label for="name">Tên danh mục:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
            <div>
                <button type="submit" name="update">Cập nhật</button>
                <a href="categories.php"><button type="button" class="cancel">Hủy</button></a>
            </div>
        </form>
    </div>
</body>

</html>