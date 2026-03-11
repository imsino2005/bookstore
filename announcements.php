<?php
// session_start();
// $conn = new mysqli("localhost", "root", "", "bookstore");
// Include database connection
include('db_connection.php');

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy danh sách thông báo, sắp xếp mới nhất trước
$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Thông Báo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <!-- Phần danh sách thông báo -->
    <h2 class="text-center">📢 Thông Báo</h2>
    <hr>
    
    <?php 
    if ($announcements->num_rows == 0) {
        echo '<p class="text-center text-muted">Chưa có thông báo nào từ cửa hàng.</p>';
    } else {
        while ($row = $announcements->fetch_assoc()) { ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row["title"]) ?></h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($row["content"])) ?></p>
                    <p class="text-muted">Đăng vào: <?= date('d/m/Y H:i', strtotime($row["created_at"])) ?></p>
                    
                    <!-- Nút Xem chi tiết và trả lời -->
                    <a href="announcement_detail.php?id=<?= $row['id'] ?>" class="btn btn-primary mt-3">Xem chi tiết & Phản hồi</a>
                </div>
            </div>
        <?php }
    } 
    ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>

<?php $conn->close(); ?>