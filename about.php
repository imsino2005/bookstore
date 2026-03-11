<!doctype html>
<html lang="vi">  <!-- Đổi sang lang="vi" cho SEO và accessibility tốt hơn -->

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cửa Hàng Sách</title>  <!-- Dịch title -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <!-- header section -->
  <?php include 'header.php'; ?>

  <!-- About Section -->
  <section id="about" class="py-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <h1 class="display-4 mb-4">Về Cửa Hàng Sách Của Chúng Tôi</h1>
          <p class="lead">Chào mừng bạn đến với cửa hàng sách của chúng tôi! Chúng tôi đam mê sách và luôn nỗ lực mang đến một bộ sưu tập đa dạng các đầu sách phù hợp với mọi sở thích đọc sách.</p>
          <p class="lead">Tại đây, bạn có thể tìm thấy nhiều thể loại phong phú bao gồm tiểu thuyết, phi hư cấu, trinh thám, lãng mạn, khoa học viễn tưởng và nhiều thể loại khác.</p>
          <p class="lead">Ngoài việc mua sách mới, chúng tôi còn tạo nền tảng để những người yêu sách có thể bán lại những cuốn sách đã qua sử dụng còn tốt. Dù bạn muốn dọn dẹp kệ sách hay tìm nơi mới cho những cuốn sách yêu thích, cửa hàng của chúng tôi chính là nơi lý tưởng để kết nối với cộng đồng yêu sách.</p>
        </div>
        <div class="col-lg-6">
          <img src="images/book-lover.png" class="img-fluid rounded" alt="Hình ảnh cửa hàng sách">
        </div>
      </div>
    </div>
  </section>

  <!-- footer section -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>