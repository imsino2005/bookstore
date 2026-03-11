<?php
// Include database connection
include('db_connection.php');
session_start();

// Kiểm tra người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Lấy ID người dùng từ session
$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng
$query = "SELECT * FROM userdetails WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Lấy đơn hàng của người dùng
$order_query = "SELECT * FROM user_orders WHERE Order_Id IN (SELECT Order_Id FROM order_manager WHERE Full_Name = '{$user['name']}')";
$order_result = mysqli_query($conn, $order_query);

// Lấy tin nhắn liên hệ của người dùng (nếu có)
$message_query = "SELECT * FROM contactus WHERE email = '{$user['email']}'";
$message_result = mysqli_query($conn, $message_query);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ Sơ - Cửa Hàng Sách</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Bảng Điều Khiển Người Dùng</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Đăng xuất</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-4">Chào mừng bạn, <?php echo htmlspecialchars($user['name']); ?>!</h1>
        <a href="index.php" class="btn btn-secondary mb-4">Quay về Trang chủ</a>

        <!-- Thông tin cá nhân -->
        <div class="card mb-4">
            <div class="card-header">
                <h3>Thông Tin Cá Nhân</h3>
            </div>
            <div class="card-body">
                <p><strong>Họ và tên:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <a href="edit_profile.php" class="btn btn-primary">Chỉnh sửa hồ sơ</a>
            </div>
        </div>

        <!-- Đơn hàng của bạn -->
        <div class="card mb-4">
            <div class="card-header">
                <h3>Đơn Hàng Của Bạn</h3>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($order_result) > 0) { ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Mã Đơn Hàng</th>
                                    <th>Tên Sản Phẩm</th>
                                    <th>Giá</th>
                                    <th>Số Lượng</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($order_result)) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['Order_Id']); ?></td>
                                        <td><?php echo htmlspecialchars($order['Item_Name']); ?></td>
                                        <td><?php echo number_format($order['Price'], 0, ',', '.') . ' ₫'; ?></td>
                                        <td><?php echo htmlspecialchars($order['Quantity']); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <p class="text-muted">Bạn chưa có đơn hàng nào.</p>
                <?php } ?>
            </div>
        </div>

        <!-- Tin nhắn của bạn -->
        <div class="card">
            <div class="card-header">
                <h3>Tin Nhắn Của Bạn</h3>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($message_result) > 0) { ?>
                    <ul class="list-group">
                        <?php while ($message = mysqli_fetch_assoc($message_result)) { ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($message['name']); ?>:</strong> 
                                <?php echo htmlspecialchars($message['message']); ?> 
                                <br><small class="text-muted">Gửi lúc: <?php echo htmlspecialchars($message['date']); ?></small>
                            </li>
                        <?php } ?>
                    </ul>
                <?php } else { ?>
                    <p class="text-muted">Bạn chưa gửi tin nhắn nào.</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>