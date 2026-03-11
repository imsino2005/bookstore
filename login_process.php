<?php
session_start(); // Bắt đầu session để theo dõi người dùng đăng nhập

$message = ''; // Biến lưu thông báo lỗi/thành công

// Xử lý form đăng nhập khi submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Kiểm tra định dạng email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Định dạng email không hợp lệ!";
    } else {
        include('db_connection.php');

        if ($conn->connect_error) {
            die("Kết nối thất bại: " . $conn->connect_error);
        }

        // Truy vấn lấy thông tin người dùng theo email (an toàn với prepared statement)
        $stmt = $conn->prepare("SELECT * FROM userdetails WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Kiểm tra mật khẩu
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id']        = $user['id'];
                $_SESSION['email']          = $user['email'];
                $_SESSION['name']           = $user['name']; // Nếu có trường name

                // Chuyển hướng về dashboard sau khi đăng nhập thành công
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Mật khẩu không đúng!";
            }
        } else {
            $message = "Không tìm thấy tài khoản với email này!";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Cửa Hàng Sách</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            max-width: 450px;
            margin: 100px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">

    <!-- Include header nếu muốn -->
    <?php // include 'header.php'; ?>

    <div class="container">
        <div class="login-container">
            <h2 class="text-center mb-4">Đăng Nhập Tài Khoản</h2>

            <?php if (!empty($message)): ?>
                <div class="alert alert-danger text-center">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Nhập email của bạn" value="<?= htmlspecialchars($email ?? '') ?>" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Nhập mật khẩu" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Đăng Nhập</button>
                </div>

                <div class="text-center mt-3">
                    <p>Chưa có tài khoản? <a href="sign-up.php" class="text-primary">Đăng ký ngay</a></p>
                    <!-- Nếu có quên mật khẩu -->
                    <!-- <p><a href="forgot-password.php">Quên mật khẩu?</a></p> -->
                </div>
            </form>
        </div>
    </div>

    <?php // include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>