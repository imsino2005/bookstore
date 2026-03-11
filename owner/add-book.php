<?php
session_start();

// Kiểm tra quyền admin
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

include('db_connection.php');

// Xử lý form thêm sách khi submit
if (isset($_POST['submit'])) {
    $title = trim($_POST['title']);
    $price = floatval($_POST['price']);
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];
    $error = '';

    // Kiểm tra trường bắt buộc
    if (empty($title)) {
        $error = "Vui lòng nhập tên sách!";
    } elseif ($price <= 0) {
        $error = "Giá sách phải lớn hơn 0!";
    } elseif (empty($image)) {
        $error = "Vui lòng chọn ảnh bìa sách!";
    } else {
        // Kiểm tra định dạng ảnh (chỉ cho phép jpg, png, jpeg, gif)
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext     = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "Chỉ chấp nhận file ảnh: jpg, jpeg, png, gif!";
        } else {
            // Upload ảnh
            $uploadDir  = "../books-img/"; // Đường dẫn tương đối từ file hiện tại
            $imagePath  = $uploadDir . time() . '_' . basename($image); // Thêm timestamp để tránh trùng tên

            if (move_uploaded_file($tmp, $imagePath)) {
                // Insert vào database (dùng prepared statement an toàn)
                $stmt = $conn->prepare("INSERT INTO books (title, price, image) VALUES (?, ?, ?)");
                $stmt->bind_param("sds", $title, $price, basename($imagePath)); // Lưu tên file ảnh

                if ($stmt->execute()) {
                    echo "
                        <script>
                        alert('Thêm sách thành công!');
                        window.location.href='dashboard.php?success=book_added';
                        </script>";
                } else {
                    $error = "Lỗi khi thêm vào cơ sở dữ liệu: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error = "Lỗi upload ảnh! Kiểm tra quyền ghi folder books-img/ (chmod 777 hoặc 755).";
            }
        }
    }

    // Nếu có lỗi → hiển thị alert và quay lại
    if ($error) {
        echo "
            <script>
            alert('" . addslashes($error) . "');
            window.history.back();
            </script>";
    }
}

mysqli_close($conn);
?>