<?php
session_start();
require 'db.php';

// Lấy danh mục
$stmt = $conn->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Xử lý xóa sản phẩm trong giỏ hàng
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Xóa tất cả
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Lấy giỏ hàng
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - Book Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            color: #333;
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
            font-size: 24px;
        }

        header nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 20px;
            transition: color 0.3s;
        }

        /* header nav a:hover {
            color: #1abc9c;
        } */

        .container {
            display: flex;
            padding: 20px 30px;
        }

        .sidebar {
            width: 220px;
            background: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            height: fit-content;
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

        .sidebar input {
            width: 100%;
            padding: 5px;
            margin-bottom: 5px;
        }

        .sidebar button {
            width: 100%;
            padding: 5px;
            background: #1abc9c;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .main-content {
            flex: 1;
            margin-left: 30px;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #1abc9c;
            color: #fff;
        }

        tr:hover {
            background: #f1f1f1;
        }

        img {
            width: 60px;
            height: 80px;
            object-fit: cover;
        }

        .actions a {
            display: inline-block;
            padding: 6px 12px;
            background: #e74c3c;
            color: #fff;
            border-radius: 4px;
            text-decoration: none;
        }

        .actions a:hover {
            background: #c0392b;
        }

        .btn-clear {
            display: inline-block;
            margin-top: 15px;
            background: #e67e22;
            color: #fff;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-clear:hover {
            background: #d35400;
        }

        .total {
            text-align: right;
            font-size: 18px;
            margin-top: 20px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #777;
            font-style: italic;
            padding: 40px 0;
        }

        .checkout-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .payment-method label {
            font-weight: bold;
            margin-right: 10px;
            font-size: 15px;
        }

        .payment-method select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
            outline: none;
            cursor: pointer;
            min-width: 200px;
        }

        .btn-order {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: #fff;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        @media(max-width:600px) {
            .checkout-row {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-order {
                width: 100%;
                text-align: center;
            }

            .payment-method select {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="container">

        <!-- SIDEBAR -->
        <?php include 'sidebar.php'; ?>
        <!-- MAIN CONTENT -->
        <main class="main-content">
            <h2>Giỏ hàng của bạn</h2>

            <?php if (count($cart) > 0): ?>



                <form action="checkout.php" method="POST">

                    <table>
                        <tr>
                            <th>Ảnh</th>
                            <th>Tên sách</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Hành động</th>
                        </tr>

                        <?php foreach ($cart as $id => $item):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><img src="images/<?php echo $item['image'] ?? 'no-image.png'; ?>"></td>
                                <td><?php echo htmlspecialchars($item['title']); ?></td>
                                <td><?php echo number_format($item['price'], 0); ?> VND</td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo number_format($subtotal, 0); ?> VND</td>
                                <td><a class="actions" href="cart.php?remove=<?php echo $id; ?>">Xóa</a></td>
                            </tr>
                        <?php endforeach; ?>

                    </table>


                    <div class="total">Tổng tiền: <?php echo number_format($total, 0); ?> VND</div>

                    <a href="cart.php?clear=1" class="btn-clear">🗑 Xóa tất cả</a>

                    <!-- THÔNG TIN GIAO HÀNG (ĐÃ THÊM) -->
                    <div class="shipping-info" style="
                margin-top: 25px;
                padding: 15px;
                border: 1px solid #ccc;
                border-radius: 8px;
                background: #f3f8f9;
            ">

                        <h3 style="margin-bottom: 10px;">Thông tin giao hàng</h3>

                        <label>Họ và tên:</label>
                        <input type="text" name="fullname" required style="
                    width:100%; padding:8px; margin-bottom:10px;
                    border:1px solid #ccc; border-radius:6px;
                ">

                        <label>Số điện thoại:</label>
                        <input type="text" name="phone" required style="
                    width:100%; padding:8px; margin-bottom:10px;
                    border:1px solid #ccc; border-radius:6px;
                ">

                        <label>Địa chỉ nhận hàng:</label>
                        <input type="text" name="address" required style="
                    width:100%; padding:8px; margin-bottom:10px;
                    border:1px solid #ccc; border-radius:6px;
                ">

                        <label>Ghi chú:</label>
                        <textarea name="note" style="
                    width:100%; padding:8px; height:80px;
                    border:1px solid #ccc; border-radius:6px;
                "></textarea>
                    </div>

                    <!-- CHỌN THANH TOÁN + NÚT ĐẶT HÀNG -->
                    <div class="checkout-row">
                        <div class="payment-method">
                            <label>Chọn phương thức thanh toán:</label>
                            <select name="payment">
                                <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                                <option value="bank">Chuyển khoản ngân hàng</option>
                                <option value="momo">Momo / ZaloPay</option>
                            </select>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <button type="submit" class="btn-order">✅ Đặt hàng</button>
                        <?php else: ?>
                            <a href="login.php" class="btn-order" style="text-align:center; display:inline-block; text-decoration:none;">
                                ✅ Đăng nhập để đặt hàng
                            </a>
                        <?php endif; ?>


                    </div>

                </form>

            <?php else: ?>
                <div class="empty">Giỏ hàng hiện đang trống!</div>
            <?php endif; ?>

        </main>
    </div>

</body>

</html>