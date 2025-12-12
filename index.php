<?php
session_start();
require 'db.php';
require 'functions.php';

// categories
$stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();

// search & filter
$search = $_GET['search'] ?? '';
$category_id = (int)($_GET['category'] ?? 0);

// PHÂN TRANG
$perPage = 8; // số sách mỗi trang
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

// tổng số sách
$countQuery = "SELECT COUNT(*) FROM books";
$paramsCount = [];
$whereCount = [];
if ($search !== '') {
    $whereCount[] = "title LIKE ?";
    $paramsCount[] = "%$search%";
}
if ($category_id) {
    $whereCount[] = "category_id = ?";
    $paramsCount[] = $category_id;
}
if ($whereCount) $countQuery .= " WHERE " . implode(" AND ", $whereCount);
$stmt = $conn->prepare($countQuery);
$stmt->execute($paramsCount);
$totalBooks = $stmt->fetchColumn();
$totalPages = ceil($totalBooks / $perPage);

// LẤY SÁCH
$query = "SELECT books.*, categories.name AS category_name
          FROM books LEFT JOIN categories ON books.category_id = categories.id";
$params = [];
$where = [];
if ($search !== '') {
    $where[] = "books.title LIKE ?";
    $params[] = "%$search%";
}
if ($category_id) {
    $where[] = "books.category_id = ?";
    $params[] = $category_id;
}
if ($where) $query .= " WHERE " . implode(" AND ", $where);
$query .= " ORDER BY books.id DESC LIMIT $perPage OFFSET $offset";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Book Store</title>
    <style>
        /* inline CSS (minimal & safe) */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #222
        }


        .container {
            display: flex;
            padding: 20px 30px;
        }



        .main {
            flex: 1;
            padding: 25px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            /* Chỉ 4 sách mỗi hàng */
            gap: 18px;
        }


        .card {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            text-align: center
        }

        .card img {
            width: 120px;
            height: 160px;
            object-fit: cover;
            margin-bottom: 8px
        }

        .card h4 {
            font-size: 15px;
            margin: 6px 0
        }

        .card p {
            font-size: 13px;
            color: #555;
            margin: 4px 0
        }

        .card a.btn {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 10px;
            background: #1abc9c;
            color: #fff;
            border-radius: 6px;
            text-decoration: none
        }

        @media(max-width:900px) {
            .container {
                flex-direction: column
            }

            .sidebar {
                width: 100%
            }
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <?php include 'sidebar.php'; ?>


        <main class="main">

            <div class="grid">
                <?php if (count($books) == 0): ?>
                    <p>Không tìm thấy sách.</p>
                    <?php else: foreach ($books as $b): ?>
                        <div class="card">
                            <img src="images/<?php echo htmlspecialchars($b['image'] ?: 'placeholder.png'); ?>" alt="">
                            <h4><?php echo htmlspecialchars($b['title']); ?></h4>
                            <p>By <?php echo htmlspecialchars($b['author']); ?></p>
                            <p><?php echo htmlspecialchars($b['category_name'] ?? ''); ?></p>
                            <p style="font-weight:600"><?php echo number_format($b['price'], 2); ?> VND</p>
                            <a class="btn" href="book_detail.php?id=<?php echo $b['id']; ?>">Xem chi tiết</a>
                            <a class="btn" style="background:#e67e22; margin-left:4px;"
                                href="book_detail.php?id=<?php echo $b['id']; ?>">
                                Mua hàng
                            </a>

                        </div>
                <?php endforeach;
                endif; ?>
            </div>
            <div class="pagination" style="text-align:center; margin-top:20px;">
                <?php if ($totalPages > 1): ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?<?php
                                    $queryString = $_GET;
                                    $queryString['page'] = $i;
                                    echo http_build_query($queryString);
                                    ?>" style="
                display:inline-block;
                padding:6px 10px;
                margin:0 4px;
                border-radius:6px;
                background: <?php echo $i == $page ? '#1abc9c' : '#eee'; ?>;
                color: <?php echo $i == $page ? '#fff' : '#333'; ?>;
                text-decoration:none;
            ">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>

        </main>
    </div>
</body>

</html>