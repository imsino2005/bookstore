<?php
session_start();
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cửa Hàng Sách</title>
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Phần header -->
    <header class="p-3 text-bg-dark">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <a href="index.php" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
                    <img src="images/logo.png" alt="Logo Cửa Hàng Sách" class="me-2" height="60">
                </a>

                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                    <li><a href="index.php" class="nav-link px-2 text-white">Trang chủ</a></li>
                    <li><a href="popular.php" class="nav-link px-2 text-white">Sách nổi bật</a></li>
                    <li><a href="about.php" class="nav-link px-2 text-white">Giới thiệu</a></li>
                    <li><a href="contact-us.php" class="nav-link px-2 text-white">Liên hệ</a></li>
                    <li><a href="announcements.php" class="nav-link px-2 text-white">Thông báo</a></li>
                </ul>

                <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search" action="search_results.php" method="get">
                    <input type="search" class="form-control form-control-dark text-bg-dark" placeholder="Tìm kiếm sách..." aria-label="Tìm kiếm" name="query" required>
                </form>

                <?php 
                $count = 0;
                if (isset($_SESSION['cart'])) {
                    $count = count($_SESSION['cart']);  
                }
                ?>

                <div class="text-end">
                    <?php if (isset($_SESSION['user_id']) || isset($_SESSION['user_logged_in'])) { ?>
                        <!-- Đã đăng nhập: hiển thị Profile và Logout -->
                        <a href="dashboard.php"><button type="button" class="btn btn-primary me-2">Hồ sơ</button></a>
                        <a href="logout.php"><button type="button" class="btn btn-outline-danger me-2">Đăng xuất</button></a>
                    <?php } else { ?>
                        <!-- Chưa đăng nhập: hiển thị Đăng ký và Đăng nhập -->
                        <a href="sign-up.php"><button type="button" class="btn btn-warning me-2">Đăng ký</button></a>
                        <a href="login.php"><button type="button" class="btn btn-outline-light me-2">Đăng nhập</button></a>
                    <?php } ?>

                    <a href="mycart.php"><button type="button" class="btn btn-outline-light me-2">
                        Giỏ hàng (<?php echo $count; ?>)
                    </button></a>
                </div>
            </div>
        </div>
    </header>

    <!-- Bootstrap JS được include ở footer hoặc mỗi trang riêng -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> -->
</body>

</html>