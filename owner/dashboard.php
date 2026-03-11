<?php
session_start();

// Prevent unauthorized access
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

// Include database connection
include('db_connection.php');

// Fetch total orders
$orderResult = $conn->query("SELECT COUNT(*) AS total_orders FROM order_manager");
$totalOrders = $orderResult->fetch_assoc()["total_orders"];

// Fetch total users
$userResult = $conn->query("SELECT COUNT(*) AS total_users FROM userdetails");
$totalUsers = $userResult->fetch_assoc()["total_users"];

// Fetch recent messages
$messageResult = $conn->query("SELECT * FROM contactus ORDER BY date DESC LIMIT 5");

// Fetch recent orders
$orders = $conn->query("SELECT * FROM order_manager ORDER BY Order_Id DESC LIMIT 10");

// Fetch recent users
$users = $conn->query("SELECT * FROM userdetails ORDER BY created_at DESC LIMIT 10");

// Fetch announcements
$announcementResult = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");

// Fetch books
$bookQuery = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng Điều Khiển Quản Trị - Cửa Hàng Sách</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-stat { transition: transform 0.2s; }
        .card-stat:hover { transform: scale(1.05); }
    </style>
</head>
<body class="bg-light">

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Chào mừng bạn, Quản trị viên</h2>
            <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
        </div>

        <h3 class="text-center mb-4">Bảng Điều Khiển Cửa Hàng Sách</h3>

        <!-- Thống kê nhanh -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card text-white bg-primary mb-3 card-stat shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">Tổng Đơn Hàng</h5>
                        <p class="card-text display-5 fw-bold"><?= number_format($totalOrders) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-white bg-success mb-3 card-stat shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">Tổng Người Dùng</h5>
                        <p class="card-text display-5 fw-bold"><?= number_format($totalUsers) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Đơn hàng gần đây -->
        <h4 class="mb-3">Đơn Hàng Gần Đây</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Mã Đơn</th>
                        <th>Khách Hàng</th>
                        <th>SĐT</th>
                        <th>Địa Chỉ</th>
                        <th>Phương Thức TT</th>
                        <th>Chi Tiết</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <tr>
                            <td><?= $order["Order_Id"] ?></td>
                            <td><?= htmlspecialchars($order["Full_Name"]) ?></td>
                            <td><?= htmlspecialchars($order["Phone_No"]) ?></td>
                            <td><?= htmlspecialchars($order["Address"]) ?></td>
                            <td><?= htmlspecialchars($order["Pay_Mode"]) ?></td>
                            <td><a href="order_details.php?order_id=<?= $order["Order_Id"] ?>" class="btn btn-info btn-sm">Xem</a></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Người dùng mới -->
        <h4 class="mt-5 mb-3">Người Dùng Gần Đây</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Ngày Đăng Ký</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?= $user["id"] ?></td>
                            <td><?= htmlspecialchars($user["email"]) ?></td>
                            <td><?= htmlspecialchars($user["created_at"]) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Tin nhắn liên hệ gần đây -->
        <h4 class="mt-5 mb-3">Tin Nhắn Liên Hệ Gần Đây</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Tin Nhắn</th>
                        <th>Ngày</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($message = $messageResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($message["name"]) ?></td>
                            <td><?= htmlspecialchars($message["email"]) ?></td>
                            <td><?= htmlspecialchars($message["message"]) ?></td>
                            <td><?= htmlspecialchars($message["date"]) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Quản lý thông báo -->
        <h4 class="mt-5 mb-3">Quản Lý Thông Báo</h4>
        <!-- Form thêm thông báo -->
        <form method="post" action="add_announcement.php" class="mb-4 bg-light p-3 rounded shadow-sm">
            <div class="mb-3">
                <input type="text" name="title" class="form-control" placeholder="Tiêu đề thông báo" required>
            </div>
            <div class="mb-3">
                <textarea name="content" class="form-control" rows="3" placeholder="Nội dung thông báo" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Thêm Thông Báo</button>
        </form>

        <!-- Danh sách thông báo -->
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Nội dung</th>
                        <th>Ngày</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($announcement = $announcementResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($announcement["title"]) ?></td>
                            <td><?= nl2br(htmlspecialchars($announcement["content"])) ?></td>
                            <td><?= htmlspecialchars($announcement["created_at"]) ?></td>
                            <td>
                                <form method="post" action="delete_announcement.php" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $announcement['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa thông báo này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Thêm sách mới -->
        <h4 class="mt-5 mb-3">Thêm Sách Mới</h4>
        <form method="post" action="add-book.php" enctype="multipart/form-data" class="mb-4 bg-light p-3 rounded shadow-sm">
            <div class="mb-3">
                <input type="text" name="title" class="form-control" placeholder="Tên sách" required>
            </div>
            <div class="mb-3">
                <input type="number" name="price" step="0.01" class="form-control" placeholder="Giá (VD: 150000)" required>
            </div>
            <div class="mb-3">
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <button type="submit" name="submit" class="btn btn-success">Thêm Sách</button>
        </form>

        <!-- Quản lý sách đã upload -->
        <h4 class="mt-5 mb-3">Quản Lý Sách Đã Upload</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên sách</th>
                        <th>Giá</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($book = $bookQuery->fetch_assoc()): ?>
                        <tr>
                            <td><?= $book['id'] ?></td>
                            <td>
                                <img src="../books-img/<?= htmlspecialchars($book['image']) ?>" width="60" alt="Ảnh sách" class="img-thumbnail">
                            </td>
                            <td><?= htmlspecialchars($book['title']) ?></td>
                            <td><?= number_format($book['price'], 0, ',', '.') ?> ₫</td>
                            <td>
                                <a href="edit-book.php?id=<?= $book['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="delete-book.php?id=<?= $book['id'] ?>" onclick="return confirm('Bạn chắc chắn muốn xóa sách này?')" class="btn btn-danger btn-sm">Xóa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>