<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require '../db.php';

// =======================
// THÊM TIN
// =======================
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("INSERT INTO news (title, content) VALUES (?, ?)");
    $stmt->execute([$title, $content]);

    header("Location: news.php");
    exit;
}

// =======================
// CẬP NHẬT TIN (POPUP)
// =======================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE news SET title=?, content=? WHERE id=?");
    $stmt->execute([$title, $content, $id]);

    header("Location: news.php");
    exit;
}

// =======================
// XÓA TIN
// =======================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM news WHERE id=?");
    $stmt->execute([$id]);

    header("Location: news.php");
    exit;
}

// =======================
// TÌM KIẾM
// =======================
$search = $_GET['search'] ?? '';
$params = [];
$where = '';

if ($search) {
    $where = " WHERE title LIKE ? OR content LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// =======================
// LẤY DANH SÁCH
// =======================
$stmt = $conn->prepare("SELECT * FROM news $where ORDER BY created_at DESC");
$stmt->execute($params);
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý tin tức</title>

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
            background: #fff;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background: #2c3e50;
            color: #fff;
        }

        form {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }

        input[type="text"],
        textarea {
            width: 98%;
            padding: 8px;
            margin: 5px 0;
        }

        textarea {
            height: 150px;
        }

        .btn {
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: .25s ease;
            margin-bottom: 6px;
        }

        .btn.edit {
            background: #f39c12;
            color: #fff;
        }

        .btn.edit:hover {
            background: #e67e22;
            transform: scale(1.05);
        }

        .btn.delete {
            background: #e74c3c;
            color: #fff;
        }

        .btn.delete:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        .search-box {
            margin-top: 10px;
            background: #fff;
            padding: 10px;
            border-radius: 5px;
        }

        /* MODAL */
        .edit-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.25s ease;
        }

        .edit-modal-content {
            background: #ffffff;
            width: 450px;
            max-width: 90%;
            padding: 25px 25px 20px;
            border-radius: 16px;
            text-align: left;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            animation: scaleIn 0.3s ease;
        }

        .edit-modal-content h3 {
            margin: 0 0 15px;
            font-size: 20px;
            text-align: center;
            color: #2c3e50;
        }

        .edit-modal-content input,
        .edit-modal-content textarea {
            width: 100%;
            padding: 12px 14px;
            margin-top: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
            transition: 0.2s ease;
            outline: none;
            background: #fafafa;
        }

        .edit-modal-content input:focus,
        .edit-modal-content textarea:focus {
            border-color: #3498db;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.08);
        }

        .edit-modal-content .btn {
            width: 48%;
            padding: 10px 0;
            font-size: 14px;
            border-radius: 10px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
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
        <h2>📰 Quản lý tin tức</h2>

        <!-- SEARCH -->
        <div class="search-box">
            <form method="get">
                <input type="text" name="search" placeholder="Tìm kiếm theo tiêu đề.." value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn">🔍 Tìm</button>
            </form>
        </div>

        <!-- ADD -->
        <form method="post">
            <h3>➕ Thêm tin</h3>
            <input type="text" name="title" placeholder="Tiêu đề" required>
            <textarea name="content" placeholder="Nội dung..." required></textarea>
            <button type="submit" name="add" class="btn edit">Thêm</button>
        </form>

        <!-- LIST -->
        <table>
            <tr>
                <th>ID</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>

            <?php foreach ($news as $n): ?>
                <tr>
                    <td><?= $n['id'] ?></td>
                    <td><?= htmlspecialchars($n['title']) ?></td>
                    <td><?= nl2br(htmlspecialchars(substr($n['content'], 0, 150))) ?>...</td>
                    <td><?= $n['created_at'] ?></td>
                    <td>
                        <button class="btn edit" onclick="openEditModal(
                    <?= $n['id'] ?>,
                    `<?= addslashes($n['title']) ?>`,
                    `<?= addslashes($n['content']) ?>`
                )">Sửa</button>

                        <button class="btn delete" onclick="openDeleteModal(<?= $n['id'] ?>)">Xóa</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- EDIT MODAL -->
    <div id="editModal" class="edit-modal">
        <div class="edit-modal-content">
            <h3>Sửa tin tức</h3>
            <form method="post">
                <input type="hidden" name="id" id="edit_id">

                <label><b>Tiêu đề</b></label>
                <input type="text" name="title" id="edit_title" placeholder="Nhập tiêu đề..." required>

                <label style="margin-top:10px; display:block;"><b>Nội dung</b></label>
                <textarea name="content" id="edit_content" rows="6" placeholder="Nhập nội dung..." required></textarea>

                <div style="margin-top:15px; display:flex; justify-content:space-between;">
                    <button type="submit" name="update" class="btn edit">💾 Lưu</button>
                    <button type="button" class="btn delete" onclick="closeEditModal()">❌ Hủy</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div id="deleteModal" class="edit-modal">
        <div class="edit-modal-content">
            <h3>Xác nhận xóa</h3>
            <p>Bạn chắc chắn muốn xóa tin này?</p>
            <div style="margin-top:15px; display:flex; justify-content:space-between;">
                <a href="#" id="confirmDeleteBtn" class="btn delete">❌ Xóa</a>
                <button type="button" class="btn edit" onclick="closeDeleteModal()">Hủy</button>
            </div>
        </div>
    </div>

    <script>
        // EDIT MODAL
        function openEditModal(id, title, content) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_content').value = content;
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // DELETE MODAL
        function openDeleteModal(id) {
            document.getElementById('confirmDeleteBtn').href = 'news.php?delete=' + id;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
    </script>

</body>

</html>