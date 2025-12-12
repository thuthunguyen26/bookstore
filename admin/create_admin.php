<?php
// create_admin.php — chạy 1 lần
require 'db.php'; // file kết nối PDO $conn

$email = 'admin@bookstore.com';
$name = 'Admin';
$password = 'admin'; // mật khẩu mong muốn
$role = 'admin';

// kiểm tra admin đã có chưa
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "Admin đã tồn tại. Cập nhật mật khẩu...<br>";
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $upd = $conn->prepare("UPDATE users SET password = ?, role = ? WHERE email = ?");
    $upd->execute([$hash, $role, $email]);
    echo "Đã cập nhật mật khẩu cho $email";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    // nếu bảng của bạn có cột name; điều chỉnh nếu khác
    $ins = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $ins->execute([$name, $email, $hash, $role]);
    echo "Tạo admin thành công: $email / $password";
}
