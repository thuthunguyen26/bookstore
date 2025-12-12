<?php
session_start();
require 'db.php';

// Lấy chi tiết sách theo id
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT books.*, categories.name AS category_name FROM books 
                        LEFT JOIN categories ON books.category_id = categories.id 
                        WHERE books.id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) {
    header('Location: index.php');
    exit;
}

// Thêm vào giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $qty = max(1, (int)$_POST['quantity']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            'title' => $book['title'],
            'price' => $book['price'],
            'image' => $book['image'],
            'quantity' => $qty
        ];
    }
    header('Location: cart.php');
    exit;
}

// Lấy danh mục
$catStmt = $conn->query("SELECT * FROM categories");
$categories = $catStmt->fetchAll();



// Khai báo search tránh lỗi
$search = $_GET['search'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($book['title']); ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f5f7;
            margin: 0;
        }

        header {
            background: #1abc9c;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 22px;
        }

        header .nav a {
            color: #fff;
            margin-left: 15px;
            text-decoration: none;
        }

        .container {
            display: flex;
        }

        /* Ô tìm kiếm + nút tìm trong Sidebar */
        .sidebar form {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 10px;
        }

        .sidebar form input[type="text"] {
            width: 90%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .sidebar form input[type="text"]:focus {
            border-color: #1abc9c;
        }

        .sidebar form button {
            width: 100%;
            padding: 8px 14px;
            background: #1abc9c;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .sidebar form button:hover {
            background: #17a589;
        }

        .sidebar {
            width: 200px;
            background: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            height: fit-content;
            margin: 20px 15px 10px 30px;
        }

        .sidebar h3 {
            margin-bottom: 15px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li a {
            display: block;
            padding: 8px 10px;
            margin-bottom: 5px;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 4px;
        }

        .sidebar ul li a:hover {
            background: #1abc9c;
            color: #fff;
        }


        .content {
            flex: 1;
            padding: 20px;
        }

        .wrapper {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .top {
            display: flex;
            gap: 20px;
        }

        .top img {
            width: 220px;
            height: 300px;
            object-fit: cover;
            border-radius: 6px;
        }

        .info h2 {
            margin-bottom: 8px;
        }

        .info p {
            margin: 6px 0;
        }

        form input[type="number"] {
            width: 80px;
            padding: 6px;
        }

        button {
            padding: 8px 12px;
            background: #1abc9c;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a.back {
            display: inline-block;
            margin-bottom: 12px;
            color: #1abc9c;
            text-decoration: none;
        }

        @media(max-width:700px) {
            .container {
                flex-direction: column;
            }

            .top {
                flex-direction: column;
                align-items: center;
            }

            .top img {
                width: 160px;
                height: 220px;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #ddd;
            }



        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <?php include 'header.php'; ?>

    <div class="container">
        <!-- SIDEBAR -->
        <?php include 'sidebar.php'; ?>
        <!-- CONTENT -->
        <main class="content">
            <div class="wrapper">
                <a class="back" href="index.php">&larr; Quay lại</a>
                <div class="top">
                    <img src="images/<?php echo htmlspecialchars($book['image'] ?: 'placeholder.png'); ?>" alt="">
                    <div class="info">
                        <h2><?php echo htmlspecialchars($book['title']); ?></h2>
                        <p><strong>Tác giả:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                        <p><strong>Danh mục:</strong> <?php echo htmlspecialchars($book['category_name'] ?? '-'); ?></p>
                        <p><strong>Giá:</strong> <?php echo number_format($book['price'], 0, ',', '.'); ?> VND</p>
                        <p><?php echo nl2br(htmlspecialchars($book['description'] ?? '')); ?></p>


                        <form method="POST" style="margin-top:12px">
                            Số lượng:
                            <input type="number" name="quantity" value="1" min="1">
                            <button type="submit" name="add">Thêm vào giỏ</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>