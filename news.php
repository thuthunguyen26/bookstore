<?php
session_start();
require 'db.php';
require 'functions.php';

// ---------------- Phân trang ----------------
$limit = 5; // số tin mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Lấy tổng số tin tức
$stmt_total = $conn->query("SELECT COUNT(*) FROM news");
$total_news = $stmt_total->fetchColumn();
$total_pages = ceil($total_news / $limit);

// Lấy tin tức cho trang hiện tại
$stmt = $conn->prepare("SELECT * FROM news ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Tin tức - Book Store</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        header {
            width: 100%;
            height: 25px;

        }



        .container {
            display: flex;
            gap: 20px;
            width: 100%;
            padding: 25px;
            align-items: flex-start;
            max-width: 1200px
        }

        .sidebar {
            width: 100px;
            background-color: #f5f5f5;
            padding: 15px;
            margin-left: 10px;
            border-radius: 8px;
            height: fit-content;
        }

        .main {
            flex: 1;
            padding: 25px;
        }

        /* Responsive */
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

        .news-item {
            background: #fff;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }

        .news-item h3 {
            margin: 0 0 10px;
            color: #333;
        }

        .news-item p {
            color: #555;
        }

        .news-item a {
            display: inline-block;
            background: #1abc9c;
            color: #fff;
            padding: 6px 12px;
            margin-top: 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .news-item a:hover {
            opacity: 0.9;
        }

        .no-news {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
            text-align: center;
        }

        .pagination a {
            display: inline-block;
            padding: 6px 12px;
            margin: 0 3px;
            text-decoration: none;
            background: #f1f1f1;
            color: #333;
            border-radius: 4px;
            transition: 0.2s;
        }


        .pagination a:hover {
            background: #1abc9c;
            color: #fff;
        }

        .pagination a.active {
            background: #1abc9c;
            color: #fff;
            pointer-events: none;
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
            <h2>Tin tức mới nhất</h2>

            <?php if (count($news) > 0): ?>
                <?php foreach ($news as $n): ?>
                    <div class="news-item">
                        <h3><?php echo htmlspecialchars($n['title']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars(substr($n['content'], 0, 200))); ?>...</p>
                        <a href="news_detail.php?id=<?php echo $n['id']; ?>">Đọc thêm</a>
                    </div>
                <?php endforeach; ?>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>">&laquo; Trước</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" <?php if ($i == $page) echo 'class="active"'; ?>>
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>">Tiếp &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="no-news">Chưa có bài viết nào!</div>
            <?php endif; ?>
        </main>

    </div>

</body>

</html>