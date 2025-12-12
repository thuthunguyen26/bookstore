<?php
// Lấy dữ liệu danh mục từ biến $categories đã load từ index.php
$stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC)
?>

<style>
    /* ---------------- Sidebar CSS ---------------- */
    .sidebar {
        width: 250px;
        background: #ecf0f1;
        padding: 20px;
        border-radius: 8px;
        height: fit-content;
    }

    .sidebar h3 {
        margin-bottom: 15px;
        color: #2c3e50;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        margin-bottom: 6px;
    }

    .sidebar ul li a {
        display: block;
        padding: 8px 10px;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 4px;
        transition: 0.2s;
    }

    .sidebar ul li a:hover {
        background: #1abc9c;
        color: #fff;
    }

    .sidebar form input {
        width: 100%;
        padding: 6px;
        margin-bottom: 8px;
        border: 1px solid #bdc3c7;
        border-radius: 4px;
    }

    .sidebar form button {
        width: 100%;
        padding: 6px;
        background: #1abc9c;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: bold;
    }

    .sidebar form button:hover {
        opacity: 0.9;
    }

    @media(max-width:900px) {
        .sidebar {
            width: 100%;
            margin-bottom: 20px;
        }
    }
</style>

<aside class="sidebar">
    <h3>Danh mục</h3>
    <ul>
        <li><a href="index.php">Tất cả</a></li>
        <?php foreach ($categories as $c): ?>
            <li>
                <a href="index.php?category=<?php echo $c['id']; ?>">
                    <?php echo htmlspecialchars($c['name']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h3>Tìm kiếm</h3>
    <form method="GET" action="index.php">
        <input type="text" name="search" placeholder="Tên sách..."
            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        <button type="submit">Tìm</button>
    </form>
</aside>