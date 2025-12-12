<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'functions.php';
?>
<link rel="stylesheet" href="assets/css/header.css">


<header>
    <h1>Book Store</h1>
    <nav>
        <a href="index.php">Trang chủ</a>
        <a href="news.php">Tin tức</a>
        <a href="cart.php">Giỏ hàng (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>

        <?php if (is_logged()): ?>
            <a href="logout.php">Đăng xuất</a>
            <?php if (is_admin()): ?>
                <a href="admin/manage_books.php">Admin</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php">Đăng nhập</a>
            <a href="register.php">Đăng ký</a>
        <?php endif; ?>
    </nav>
</header>