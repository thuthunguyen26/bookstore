<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
?>
<h2>Chào Admin <?php echo $_SESSION['user_name']; ?></h2>