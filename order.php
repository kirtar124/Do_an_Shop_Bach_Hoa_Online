  <?php
session_start();
require_once "ketnoi.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION['hoten'])) {
    header("Location: formdn.php");
    exit();
}

$hoten = $_SESSION['hoten'];

// Lấy tất cả đơn hàng của người dùng
$sql_orders = "SELECT * FROM orders WHERE hoten = ? ORDER BY order_date DESC";
$stmt_orders = $connect->prepare($sql_orders);
$stmt_orders->bind_param("s", $hoten);
$stmt_orders->execute();
$result_orders = $stmt_orders->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lịch Sử Đơn Hàng</title>
    <style>
       body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fdfdfd;
    padding: 10px 40px;
    border-bottom: 1px solid #ccc;
}

.logo img {
    height: 80px;
    width: auto;
}

.title {
    flex-grow: 1;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #111;
    margin: 0;
}

/* User info và logout */
.user-info {
    text-align: right;
    font-size: 16px;
    color: #333;
    white-space: nowrap;
}

.user-info button {
    margin-left: 10px;
    background-color: #e74c3c;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

/* Navigation menu */
.nav {
    display: flex;
            justify-content: space-between;
            padding: 10px;
            background: #eee;
}

 button {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 5px;
            cursor: pointer;
        }

.nav button:hover {
    background-color: #2980b9;
}

/* Danh sách đơn hàng */
.order-list {
    max-width: 800px;
    margin: 20px auto;
}

.order {
    background: white;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 20px;
    padding: 15px;
}

.order h3 {
    margin-top: 0;
    color: #333;
}

.order ul {
    list-style: none;
    padding: 0;
}

.order li {
    padding: 5px 0;
    border-bottom: 1px solid #eee;
}

.order .total {
    font-weight: bold;
    color: #e74c3c;
    margin-top: 10px;
}

/* Footer */
.footer {
    text-align: center;
    padding: 20px;
    background: #f8f8f8;
    margin-top: 20px;
}
    </style>
</head>
<body>
    <div class="header">
    <div class="logo">
        <img src="https://i.pinimg.com/736x/fe/25/4d/fe254d40961bb7551b1472de8b579e10.jpg" alt="Logo">
    </div>

    <h1 class="title">Lịch Sử Đơn Hàng</h1>

    <div class="user-info">
        Xin chào, <?php echo htmlspecialchars($_SESSION['hoten']); ?>!
        <a href="logout.php"><button>Đăng Xuất</button></a>
    </div>
</div>

    <div class="nav">
        <div class="menu">
            <button onclick="window.location.href='homepage.php'">Trang Chủ</button>
            <button onclick="window.location.href='shop.php'">Sản Phẩm</button>
            <button onclick="window.location.href='order.php'">Lịch sử đặt hàng</button>
        </div>
    </div>

    <div class="order-list">
        <?php
        if ($result_orders->num_rows === 0) {
            echo '<p style="text-align: center;">Bạn chưa có đơn hàng nào.</p>';
        } else {
            while ($order = $result_orders->fetch_assoc()) {
                $order_id = isset($order['order_id']) ? $order['order_id'] : $order['id'];
                $order_date = $order['order_date'];
                $total_price = $order['total_price'];

                // Lấy chi tiết đơn hàng
                $sql_details = "SELECT * FROM order_details WHERE order_id = ?";
                $stmt_details = $connect->prepare($sql_details);
                $stmt_details->bind_param("i", $order_id);
                $stmt_details->execute();
                $result_details = $stmt_details->get_result();

                echo '
                <div class="order">
                    <h3>Đơn hàng #' . $order_id . ' - Ngày đặt: ' . $order_date . '</h3>
                    <ul>';
                while ($detail = $result_details->fetch_assoc()) {
                    echo '<li>' . htmlspecialchars($detail['product_name']) . ' - Giá: ' . number_format($detail['price']) . 'đ - Số lượng: ' . $detail['quantity'] . '</li>';
                }
                echo '</ul>
                    <p class="total">Tổng giá trị: ' . number_format($total_price) . 'đ</p>
                </div>';

                $stmt_details->close();
            }
        }
        $stmt_orders->close();
        ?>
    </div>

    <div class="footer">
        © 2025 Trang Mua Hàng - Thiết kế mẫu đơn giản
    </div>
</body>
</html>
<?php $connect->close();?>
