<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng Ký - Cửa Hàng Sách</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script> <!-- File chứa hàm validation() đã Việt hóa -->
</head>

<body>
  <!-- header starts here -->
  <?php include 'header.php'; ?>

  <!-- form starts here -->
  <div class="container col-xl-10 col-xxl-8 px-4 py-5">
    <div class="row align-items-center g-lg-5 py-5">
      <div class="col-lg-7 text-center text-lg-start">
        <h1 class="display-4 fw-bold lh-1 text-body-emphasis mb-3">Chào mừng đến với Cửa Hàng Sách!</h1>
        <p class="col-lg-10 fs-4">Đăng ký ngay hôm nay để mở khóa toàn bộ tiềm năng của cửa hàng. Trải nghiệm tích hợp mượt mà, các tính năng mạnh mẽ và giao diện thân thiện được thiết kế để nâng tầm trải nghiệm mua sắm của bạn.</p>
      </div>

      <div class="col-md-10 mx-auto col-lg-5">
        <form class="p-4 p-md-5 border rounded-3 bg-body-tertiary" 
              action="connect.php" 
              onsubmit="return validation()" 
              method="post">
          <div class="form-floating mb-3">
            <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com" name="email" required autofocus>
            <label for="floatingInput">Địa chỉ email</label>
          </div>
          <div class="form-floating mb-3">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Mật khẩu" name="password" required>
            <label for="floatingPassword">Mật khẩu</label>
          </div>
          <div class="checkbox mb-3">
            <label>
              <input type="checkbox" value="remember-me"> Ghi nhớ đăng nhập
            </label>
          </div>
          <button class="w-100 btn btn-lg btn-primary" type="submit">Đăng ký</button>
          <hr class="my-4">
          <small class="text-body-secondary">Đã có tài khoản? <a href="login.php" class="text-primary">Đăng nhập ngay</a></small>
        </form>
      </div>
    </div>
  </div>

  <!-- footer section -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>