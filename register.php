<?php
// register.php
session_start();
require 'db.php';
require 'functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pwd = $_POST['password'];
    $confirm = $_POST['confirm'];
    if ($pwd !== $confirm) $error = 'Mật khẩu không khớp';
    else {
        $s = $conn->prepare("SELECT id FROM users WHERE email=?");
        $s->execute([$email]);
        if ($s->rowCount() > 0) $error = 'Email đã tồn tại';
        else {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
            $ins->execute([$name, $email, $hash]);
            $_SESSION['user_id'] = $conn->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = 'user';
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Đăng ký</title>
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
        <h2>Đăng ký</h2>
        <?php if ($error) echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Họ & tên" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <input type="password" name="confirm" placeholder="Nhập lại mật khẩu" required>
            <button type="submit">Đăng ký</button>
        </form>
        <a href="login.php">Đã có tài khoản? Đăng nhập</a>
    </div>
</body>

</html>