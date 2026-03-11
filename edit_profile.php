<?php
session_start();

// Kiểm tra người dùng đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Include database connection
include('db_connection.php');

// Lấy ID người dùng từ session
$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng
$query = "SELECT * FROM userdetails WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Xử lý form submit để cập nhật hồ sơ hoặc đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Xử lý cập nhật hồ sơ
    if (isset($_POST['name']) && isset($_POST['email'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        // Cập nhật thông tin hồ sơ
        $update_query = "UPDATE userdetails SET name = '$name', email = '$email' WHERE id = '$user_id'";
        if (mysqli_query($conn, $update_query)) {
            $message = "Hồ sơ đã được cập nhật thành công!";
        } else {
            $message = "Lỗi khi cập nhật hồ sơ: " . mysqli_error($conn);
        }
    }

    // Xử lý đổi mật khẩu
    if (!empty($_POST['current_password']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
        $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
        $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
        $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

        // Kiểm tra mật khẩu hiện tại
        if (password_verify($current_password, $user['password'])) {
            // Kiểm tra mật khẩu mới và xác nhận khớp nhau
            if ($new_password === $confirm_password) {
                // Mã hóa mật khẩu mới
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $password_update_query = "UPDATE userdetails SET password = '$hashed_password' WHERE id = '$user_id'";

                if (mysqli_query($conn, $password_update_query)) {
                    $message = "Mật khẩu đã được đổi thành công!";
                } else {
                    $message = "Lỗi khi đổi mật khẩu: " . mysqli_error($conn);
                }
            } else {
                $message = "Mật khẩu mới và xác nhận không khớp!";
            }
        } else {
            $message = "Mật khẩu hiện tại không đúng!";
        }
    }
}

// Lấy lại thông tin người dùng sau khi cập nhật (nếu có)
$query = "SELECT * FROM userdetails WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh Sửa Hồ Sơ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Chỉnh Sửa Hồ Sơ</h1>

    <?php if (isset($message)) { ?>
        <div class="alert <?php echo strpos($message, 'thành công') !== false ? 'alert-success' : 'alert-danger'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <!-- Nút quay về Dashboard -->
    <a href="dashboard.php" class="btn btn-secondary mb-4">Quay về Bảng điều khiển</a>

    <!-- Form cập nhật thông tin cá nhân -->
    <form method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Họ và tên</label>
            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
    </form>

    <hr class="my-5">

    <!-- Form đổi mật khẩu -->
    <h2 class="mb-4">Đổi Mật Khẩu</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="current_password" class="form-label">Mật khẩu hiện tại</label>
            <input type="password" id="current_password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="new_password" class="form-label">Mật khẩu mới</label>
            <input type="password" id="new_password" name="new_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Xác nhận mật khẩu mới</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-warning">Đổi mật khẩu</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>