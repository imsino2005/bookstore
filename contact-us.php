<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liên Hệ - Cửa Hàng Sách</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <!-- header section -->
  <?php include 'header.php'; ?>

  <!-- Contact Section -->
  <section id="contact" class="py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h2 class="display-4 mb-4">Liên Hệ Với Chúng Tôi</h2>
          <p class="lead">Bạn có câu hỏi hoặc góp ý? Chúng tôi rất mong nhận được phản hồi từ bạn!</p>

          <form action="connect2.php" method="post">
            <div class="mb-3">
              <label for="name" class="form-label">Họ và tên</label>
              <input type="text" class="form-control" id="name" placeholder="Nhập họ và tên của bạn" name="name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Địa chỉ email</label>
              <input type="email" class="form-control" id="email" placeholder="Nhập email của bạn" name="email" required>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Tin nhắn</label>
              <textarea class="form-control" id="message" rows="5" placeholder="Viết câu hỏi hoặc góp ý của bạn tại đây..." name="message" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Gửi tin nhắn</button>
          </form>

        </div>
        <div class="col-lg-6">
          <h3 class="mb-4">Địa chỉ của chúng tôi</h3>
          <p class="lead">Bạn có thể ghé thăm cửa hàng sách tại địa chỉ sau:</p>
          <address>
            123 Đường Nguyễn Huệ<br>
            Phường 1, TP. Cao Lãnh<br>
            Tỉnh Đồng Tháp, Việt Nam
          </address>
          <!-- Nếu muốn thêm Google Maps embed hoặc số điện thoại, email -->
          <p class="mt-3">
            <strong>Email:</strong> lienhe@cuahangsach.vn<br>
            <strong>Hotline:</strong> 0123 456 789
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- footer section -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>