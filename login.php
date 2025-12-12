<?php
// login.php
session_start();
require 'db.php';
require 'functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $pwd   = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' || $pwd === '') {
        $error = 'Vui lòng nhập email và mật khẩu';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($u && password_verify($pwd, $u['password'])) {
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['user_name'] = $u['name'];
            $_SESSION['role'] = $u['role'];

            // phân quyền
            if ($u['role'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Email hoặc mật khẩu không đúng';
        }
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Đăng nhập</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f6f8;
            padding: 40px
        }

        .box {
            max-width: 360px;
            margin: 0 auto;
            background: #fff;
            padding: 18px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08)
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px
        }

        button {
            width: 100%;
            padding: 10px;
            background: #1abc9c;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer
        }

        .error {
            color: red;
            text-align: center
        }

        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #1abc9c
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Đăng nhập</h2>
        <?php if ($error) echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="password" placeholder="Mật khẩu" required>
            <button type="submit">Đăng nhập</button>
        </form>
        <a href="register.php">Tạo tài khoản mới</a>
    </div>
</body>

</html>