<?php
// functions.php
if (session_status() == PHP_SESSION_NONE) session_start();

function is_logged()
{
    return isset($_SESSION['user_id']);
}
function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
function cart_count()
{
    return isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
}
function cart_total()
{
    $total = 0;
    if (!isset($_SESSION['cart'])) return 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}
