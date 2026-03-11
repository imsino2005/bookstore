<?php
// session_start();
// $conn = new mysqli("localhost", "root", "", "bookstore");
// Include database connection
include('db_connection.php');

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy ID thông báo từ URL
$announcement_id = $_GET['id'];

// Lấy chi tiết thông báo
$announcement = $conn->query("SELECT * FROM announcements WHERE id = $announcement_id")->fetch_assoc();

// Lấy các phản hồi cho thông báo này
$replies = $conn->query("SELECT * FROM announcement_replies WHERE announcement_id = $announcement_id ORDER BY created_at DESC");

// Kiểm tra người dùng đã đăng nhập để lấy user_id
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Chi Tiết Thông Báo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        window.onload = function() {
            // Tập trung vào ô nhập phản hồi ngay khi trang tải
            document.getElementById("replyText").focus();
        };
    </script>
    <style>
        /* Căn chỉnh các phản hồi */
        .reply-other {
            text-align: left;
            background-color: #f1f1f1;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .reply-user {
            text-align: right;
            background-color: #d1e7dd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            margin-left: 50px; /* Tránh chồng lấn */
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <!-- Phần chi tiết thông báo -->
    <h2 class="text-center">📢 <?= htmlspecialchars($announcement["title"]) ?></h2>
    <p class="text-muted">Đăng vào: <?= $announcement["created_at"] ?></p>
    <p><?= nl2br(htmlspecialchars($announcement["content"])) ?></p>

    <!-- Phần phản hồi -->
    <h5>Phản hồi:</h5>
    <?php 
    if ($replies->num_rows == 0) {
        echo '<p class="text-muted">Chưa có phản hồi nào.</p>';
    }
    while ($reply = $replies->fetch_assoc()) {
        // Lấy thông tin người dùng nếu có user_id (không phải ẩn danh)
        if ($reply['user_id']) {
            $userResult = $conn->query("SELECT * FROM userdetails WHERE id = " . $reply['user_id']);
            $user = $userResult->fetch_assoc();
            $username = htmlspecialchars($user['name']);
        } else {
            $username = "Ẩn danh";
        }

        // Xác định phản hồi của người dùng hiện tại để căn phải
        if ($reply['user_id'] == $user_id) {
            $reply_class = "reply-user";
        } else {
            $reply_class = "reply-other";
        }

        echo "<div class='$reply_class'>
                <strong>" . $username . ":</strong>
                <p>" . nl2br(htmlspecialchars($reply["reply_text"])) . "</p>
                <small>Phản hồi lúc: " . $reply["created_at"] . "</small>
              </div>";
    }
    ?>

    <!-- Form trả lời -->
    <?php if (isset($_SESSION["user_logged_in"])) { ?>
        <form method="POST" action="add_reply.php" class="mt-3">
            <input type="hidden" name="announcement_id" value="<?= $announcement["id"] ?>">
            <textarea id="replyText" name="reply_text" class="form-control" placeholder="Nhập phản hồi của bạn..." rows="3" required></textarea>
            <button type="submit" class="btn btn-primary mt-2">Gửi phản hồi</button>
        </form>
    <?php } else { ?>
        <form method="POST" action="add_reply.php" class="mt-3">
            <input type="hidden" name="announcement_id" value="<?= $announcement["id"] ?>">
            <textarea id="replyText" name="reply_text" class="form-control" placeholder="Nhập phản hồi (ẩn danh)..." rows="3" required></textarea>
            <button type="submit" class="btn btn-primary mt-2">Gửi phản hồi</button>
        </form>
        <p class="text-muted mt-2">Bạn cần <a href="login.php">đăng nhập</a> để phản hồi bằng tên tài khoản.</p>
    <?php } ?>

    <a href="announcements.php" class="btn btn-secondary mt-3">Quay lại danh sách thông báo</a>
</div>

<?php include 'footer.php'; ?>

</body>
</html>

<?php $conn->close(); ?>