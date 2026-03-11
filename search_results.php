<?php
// Lấy từ khóa tìm kiếm từ URL
$query = isset($_GET['query']) ? $_GET['query'] : '';

// Gọi API Open Library để lấy dữ liệu sách
$url = "https://openlibrary.org/search.json?q=" . urlencode($query);
$response = @file_get_contents($url); // @ để tránh warning nếu không có mạng

if ($response === false) {
    $results = [];
} else {
    $data = json_decode($response, true);
    $results = isset($data['docs']) ? $data['docs'] : [];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kết Quả Tìm Kiếm - Cửa Hàng Sách</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- header section -->
  <?php include 'header.php'; ?>

  <div class="container mt-4">
    <h2 class="mb-4">Kết quả tìm kiếm cho "<strong><?php echo htmlspecialchars($query); ?></strong>"</h2>

    <?php if (empty($results)): ?>
      <div class="alert alert-info text-center py-5">
        <h4>Không tìm thấy sách nào phù hợp.</h4>
        <p>Vui lòng thử từ khóa khác hoặc kiểm tra chính tả.</p>
      </div>
    <?php else: ?>
      <div class="row">
        <?php foreach ($results as $book): ?>
          <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">
              <?php if (isset($book['cover_i'])): ?>
                <img src="https://covers.openlibrary.org/b/id/<?php echo $book['cover_i']; ?>-M.jpg" 
                     class="card-img-top" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>">
              <?php else: ?>
                <img src="https://via.placeholder.com/200x300?text=Không+có+ảnh" 
                     class="card-img-top" 
                     alt="Không có ảnh bìa">
              <?php endif; ?>

              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($book['title']); ?></h5>
                <p class="card-text text-muted">
                  Tác giả: <?php echo isset($book['author_name']) ? implode(', ', $book['author_name']) : 'Chưa rõ'; ?>
                </p>
                <p class="card-text text-muted">
                  Năm xuất bản đầu tiên: <?php echo isset($book['first_publish_year']) ? $book['first_publish_year'] : 'Chưa rõ'; ?>
                </p>
                <!-- Nếu muốn thêm nút xem chi tiết hoặc thêm vào giỏ (tùy chỉnh sau) -->
                <!-- <a href="#" class="btn btn-primary mt-auto">Xem chi tiết</a> -->
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="text-center mt-4">
        <small class="text-muted">Dữ liệu được lấy từ Open Library API. Kết quả có thể thay đổi theo thời gian thực.</small>
      </div>
    <?php endif; ?>
  </div>

  <!-- footer section -->
  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>