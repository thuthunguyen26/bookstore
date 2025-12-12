<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require '../db.php';

// Thư mục lưu ảnh
$uploadDir = '../images/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Xử lý thêm sách
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Upload ảnh
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }

    $stmt = $conn->prepare("INSERT INTO books (title, author, category_id, price, image, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author, $category_id, $price, $imageName, $description]);
    header("Location: books.php");
    exit;
}

// Xử lý xóa sách
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("SELECT image FROM books WHERE id=?");
    $stmt->execute([$id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($book && $book['image'] && file_exists($uploadDir . $book['image'])) {
        unlink($uploadDir . $book['image']);
    }
    $stmt = $conn->prepare("DELETE FROM books WHERE id=?");
    $stmt->execute([$id]);
    header("Location: books.php");
    exit;
}

// Tìm kiếm
$search_title = $_GET['search_title'] ?? '';
$search_author = $_GET['search_author'] ?? '';
$search_category = $_GET['search_category'] ?? '';

$conditions = [];
$params = [];

if ($search_title) {
    $conditions[] = "b.title LIKE ?";
    $params[] = "%$search_title%";
}
if ($search_author) {
    $conditions[] = "b.author LIKE ?";
    $params[] = "%$search_author%";
}
if ($search_category) {
    $conditions[] = "b.category_id = ?";
    $params[] = $search_category;
}

$where = '';
if (count($conditions) > 0) {
    $where = " WHERE " . implode(' AND ', $conditions);
}

// Lấy danh sách sách
$stmt = $conn->prepare("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id=c.id $where");
$stmt->execute($params);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy danh mục
$categories = $conn->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý sách</title>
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
            vertical-align: middle;
        }

        th {
            background: #2c3e50;
            color: #fff;
        }

        img {
            max-width: 80px;
            max-height: 100px;
        }

        #addFormBtn {
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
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

        .flex-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        /* Modal thêm sách */
        .add-modal {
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

        .add-modal-content {
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            min-width: 400px;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .add-modal-content h3 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 22px;
            color: #2c3e50;
            /* màu xanh đậm */
            text-align: center;
            /* căn giữa */
            font-weight: 600;
            border-bottom: 2px solid #27ae60;
            /* gạch dưới màu xanh */
            padding-bottom: 10px;
        }


        /* Modal xóa sách */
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

        .btn.edit,
        .btn.delete {
            display: inline-block;
            /* đảm bảo nút là block nội tuyến */
            margin: 5px 0;
            /* khoảng cách trên dưới */
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
        }

        .btn.edit {
            background-color: #f1c40f;
            color: #fff;
        }

        .btn.delete {
            background-color: #e74c3c;
            color: #fff;
        }
    </style>
    <script>
        function toggleForm() {
            document.getElementById('addFormModal').style.display = 'flex';
        }

        function closeAddForm() {
            document.getElementById('addFormModal').style.display = 'none';
        }

        function openDeleteModal(id) {
            document.getElementById('deleteModal' + id).style.display = 'flex';
        }

        function closeDeleteModal(id) {
            document.getElementById('deleteModal' + id).style.display = 'none';
        }
        window.onclick = function(event) {
            var addModal = document.getElementById('addFormModal');
            if (event.target == addModal) {
                addModal.style.display = "none";
            }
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
        <h2>Quản lý sách</h2>

        <div class="flex-container">
            <form id="searchForm" method="get" style="display:flex; align-items:center;">
                <input type="text" name="search_title" placeholder="Tên sách..." value="<?php echo htmlspecialchars($search_title ?? ''); ?>">
                <input type="text" name="search_author" placeholder="Tác giả..." value="<?php echo htmlspecialchars($search_author ?? ''); ?>">
                <select name="search_category">
                    <option value="">Chọn danh mục</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php if ($search_category == $cat['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">🔍 Tìm kiếm</button>
            </form>

            <button id="addFormBtn" onclick="toggleForm()">➕ Thêm sách</button>
        </div>

        <!-- Modal Thêm sách -->
        <div id="addFormModal" class="add-modal">
            <div class="add-modal-content">
                <h3>Thêm sách mới</h3>
                <form method="post" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:10px;">

                    <div style="display:flex; align-items:center; gap:10px;">
                        <label for="title" style="width:120px;">Tên sách</label>
                        <input type="text" id="title" name="title" required style="flex:1; padding:8px;">
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">
                        <label for="author" style="width:120px;">Tác giả</label>
                        <input type="text" id="author" name="author" required style="flex:1; padding:8px;">
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">
                        <label for="category_id" style="width:120px;">Danh mục</label>
                        <select id="category_id" name="category_id" required style="flex:1; padding:8px;">
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">
                        <label for="price" style="width:120px;">Giá</label>
                        <input type="number" id="price" name="price" required style="flex:1; padding:8px;">
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">
                        <label for="description" style="width:120px;">Mô tả</label>
                        <textarea id="description" name="description" rows="3" style="flex:1; padding:8px;"></textarea>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">
                        <label for="image" style="width:120px;">Ảnh sách</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>

                    <div style="margin-top:15px; text-align:right;">
                        <button type="submit" name="add" class="btn" style="background:#27ae60; color:#fff; padding:8px 15px; border-radius:5px;">Thêm</button>
                        <button type="button" class="btn" onclick="closeAddForm()" style="background:#e74c3c; color:#fff; padding:8px 15px; border-radius:5px;">Hủy</button>
                    </div>

                </form>


            </div>
        </div>

        <!-- Bảng danh sách sách -->
        <table>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?php echo $book['id']; ?></td>
                    <td>
                        <?php if ($book['image'] && file_exists($uploadDir . $book['image'])): ?>
                            <img src="../images/<?php echo $book['image']; ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <?php else: ?>Không có<?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                    <td><?php echo htmlspecialchars($book['category_name']); ?></td>
                    <td><?php echo number_format($book['price']); ?>₫</td>
                    <td><?php echo nl2br(htmlspecialchars($book['description'] ?? '')); ?></td>
                    <td>
                        <a class="btn edit" href="edit_book.php?id=<?php echo $book['id']; ?>">Sửa</a>
                        <button class="btn delete" type="button" onclick="openDeleteModal(<?php echo $book['id']; ?>)">Xóa</button>
                    </td>

                    <!-- Modal xóa -->
                    <div id="deleteModal<?php echo $book['id']; ?>" class="delete-modal">
                        <div class="delete-modal-content">
                            <p>Bạn có chắc muốn xóa <strong><?php echo htmlspecialchars($book['title']); ?></strong>?</p>
                            <form method="get" action="books.php">
                                <input type="hidden" name="delete" value="<?php echo $book['id']; ?>">
                                <button type="submit" class="btn delete">Xác nhận</button>
                                <button type="button" class="btn" onclick="closeDeleteModal(<?php echo $book['id']; ?>)">Hủy</button>
                            </form>
                        </div>
                    </div>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>

</html>