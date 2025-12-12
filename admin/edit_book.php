<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require '../db.php';

// Thư mục lưu ảnh
$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Lấy ID sách cần sửa
if (!isset($_GET['id'])) {
    header("Location: books.php");
    exit;
}

$id = $_GET['id'];

// Lấy thông tin sách hiện tại
$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$book) {
    header("Location: books.php");
    exit;
}

// Lấy danh mục
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

// Xử lý submit form chỉnh sửa
if (isset($_POST['edit'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];

    $imageName = $book['image']; // giữ ảnh cũ nếu không upload mới

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Xóa ảnh cũ nếu có
        if ($book['image'] && file_exists($uploadDir . $book['image'])) {
            unlink($uploadDir . $book['image']);
        }
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, category_id=?, price=?, image=? WHERE id=?");
    $stmt->execute([$title, $author, $category_id, $price, $imageName, $id]);
    header("Location: books.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa sách</title>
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
            max-width: 600px;
            margin: 0 auto;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background: #27ae60;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #2ecc71;
        }

        .preview img {
            max-width: 120px;
            margin-top: 10px;
        }

        a.back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #3498db;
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
        <h2>Chỉnh sửa sách</h2>

        <form method="post" enctype="multipart/form-data">
            <label>Tên sách</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

            <label>Tác giả</label>
            <input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>

            <label>Danh mục</label>
            <select name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php if ($book['category_id'] == $cat['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Giá</label>
            <input type="number" name="price" value="<?php echo $book['price']; ?>" required>

            <label>Ảnh hiện tại</label>
            <div class="preview">
                <?php if ($book['image'] && file_exists($uploadDir . $book['image'])): ?>
                    <img src="../uploads/<?php echo $book['image']; ?>" alt="Ảnh sách">
                <?php else: ?>
                    Không có ảnh
                <?php endif; ?>
            </div>

            <label>Thay đổi ảnh</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" name="edit">Lưu thay đổi</button>
        </form>

        <a href="books.php" class="back">← Quay lại quản lý sách</a>
    </div>

</body>

</html>