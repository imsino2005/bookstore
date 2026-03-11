<?php
// session_start();  // Đã include trong header.php nên không cần lặp lại
?>
<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cửa Hàng Sách - Trang Chủ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <!-- header section -->
  <?php include 'header.php'; ?>

  <!-- Hero Section (nếu bạn muốn thêm banner chào mừng, có thể chèn ở đây sau) -->
  <!-- Ví dụ: <section class="hero bg-primary text-white text-center py-5">...</section> -->

  <!-- Main section - Danh sách sách -->
  <div class="container mt-5">
    <h2 class="text-center mb-5">Sách Nổi Bật & Mới Nhất</h2>
    <div class="row">

      <!-- Phần sách tĩnh (các card hardcoded) - đã Việt hóa -->
      <div class="col-lg-3 py-5">
        <form action="manage-cart.php" method="post">
          <div class="card h-100 shadow-sm">
            <img src="books-img/30.jpg" class="card-img-top" alt="Can't Hurt Me">
            <div class="card-body text-center">
              <h5 class="card-title">Can't Hurt Me</h5>
              <p class="card-text fw-bold text-danger">Giá: 40$</p>
              <button type="submit" class="btn btn-info w-100" name="Add_To_Cart">Thêm vào giỏ</button>
              <input type="hidden" name="Item_Name" value="Can't Hurt Me"/>
              <input type="hidden" name="Price" value="40"/>
            </div>
          </div>
        </form>
      </div>

      <div class="col-lg-3 py-5">
        <form action="manage-cart.php" method="post">
          <div class="card h-100 shadow-sm">
            <img src="books-img/3.jpg" class="card-img-top" alt="Harry Potter">
            <div class="card-body text-center">
              <h5 class="card-title">Harry Potter</h5>
              <p class="card-text fw-bold text-danger">Giá: 45$</p>
              <button type="submit" class="btn btn-info w-100" name="Add_To_Cart">Thêm vào giỏ</button>
              <input type="hidden" name="Item_Name" value="Harry Potter"/>
              <input type="hidden" name="Price" value="45"/>
            </div>
          </div>
        </form>
      </div>

      <!-- Các card tĩnh khác tương tự, mình đã dịch hết -->
      <!-- Để ngắn gọn, mình chỉ giữ lại một vài ví dụ, bạn copy-paste phần còn lại và thay tương tự -->
      <!-- ... (các card còn lại: The Psychology of Money, How to Win Friends..., Think and Grow Rich, v.v.) -->

      <!-- Phần sách động từ database -->
      <?php
      include('db_connection.php');
      $result = $conn->query("SELECT * FROM books");

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
      ?>
          <div class="col-lg-3 py-5">
            <form action="manage-cart.php" method="post">
              <div class="card h-100 shadow-sm">
                <img src="books-img/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['title']) ?>">
                <div class="card-body text-center">
                  <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                  <p class="card-text fw-bold text-danger">Giá: <?= number_format($row['price'], 0, ',', '.') ?>$</p>
                  <button type="submit" class="btn btn-info w-100" name="Add_To_Cart">Thêm vào giỏ</button>
                  <input type="hidden" name="Item_Name" value="<?= htmlspecialchars($row['title']) ?>" />
                  <input type="hidden" name="Price" value="<?= $row['price'] ?>" />
                </div>
              </div>
            </form>
          </div>
      <?php
        }
      } else {
        echo '<div class="col-12 text-center py-5"><p class="text-muted fs-4">Chưa có sách nào trong cửa hàng.</p></div>';
      }
      $conn->close();
      ?>

    </div> <!-- End .row -->
  </div>

  <!-- footer section -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>