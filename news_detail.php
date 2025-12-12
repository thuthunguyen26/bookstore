<?php
session_start();
require 'db.php';
require 'functions.php';

// Lấy ID bài viết từ URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id < 1) {
    header("Location: news.php");
    exit();
}

// Lấy thông tin bài viết
$stmt = $conn->prepare("SELECT * FROM news WHERE id = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$news = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu bài viết không tồn tại → trả về trang danh sách
if (!$news) {
    echo "<script>alert('Bài viết không tồn tại!'); window.location='news.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($news['title']); ?> - Book Store</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .container {
            display: flex;
            gap: 20px;
            width: 90%;
            padding: 20px;
            align-items: flex-start;
        }

        header {
            height: 25px;
            /* hoặc 55px nếu muốn nhỏ hơn nữa */

        }

        .sidebar {
            width: 220px;
            background-color: #f5f5f5;
            padding: 15px;
            margin-left: 10px;
            border-radius: 8px;
            height: fit-content;
        }

        .main {
            flex: 1;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .main h2 {
            margin-top: 0;
            color: #333;
        }

        .content {
            color: #555;
            line-height: 1.6;
            white-space: pre-line;
        }

        a.back-btn {
            display: inline-block;
            margin-top: 20px;
            background: #1abc9c;
            padding: 10px 16px;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
        }

        a.back-btn:hover {
            opacity: 0.9;
        }

        @media(max-width:900px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                margin-left: 0;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">

        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Main content -->
        <main class="main">
            <h2><?php echo htmlspecialchars($news['title']); ?></h2>

            <div class="content">
                <?php echo nl2br(htmlspecialchars($news['content'])); ?>
            </div>

            <a class="back-btn" href="news.php">← Quay lại danh sách</a>
        </main>

    </div>

</body>

</html>