<?php
session_start();
?>
<!doctype html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Giỏ Hàng - Cửa Hàng Sách</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <!-- header section -->
  <?php include 'header.php'; ?>

  <!-- main body -->
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center border rounded bg-light my-5">
        <h1>Giỏ Hàng Của Bạn</h1>
      </div>

      <div class="col-lg-9">

        <table class="table">
          <thead class="text-center">
            <tr>
              <th scope="col">STT</th>
              <th scope="col">Tên Sản Phẩm</th>
              <th scope="col">Giá</th>
              <th scope="col">Số Lượng</th>
              <th scope="col">Thành Tiền</th>
              <th scope="col"></th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
              $sr = 0;
              foreach ($_SESSION['cart'] as $key => $value) {
                $sr++;
                echo "
                <tr>
                  <td>$sr</td>
                  <td>" . htmlspecialchars($value['Item_Name']) . "</td>
                  <td>" . number_format($value['Price'], 0, ',', '.') . " $ <input type='hidden' class='iprice' value='" . $value['Price'] . "'></td>
                  <td>
                    <form action='manage-cart.php' method='POST'>
                      <input class='text-center iquantity form-control w-50 mx-auto' name='Mod_Quantity' onchange='this.form.submit()' type='number' value='" . $value['Quantity'] . "' min='1' max='10'>
                      <input type='hidden' name='Item_Name' value='" . htmlspecialchars($value['Item_Name']) . "'>
                    </form>
                  </td>
                  <td class='itotal fw-bold text-danger'></td>
                  <td>
                    <form action='manage-cart.php' method='POST'>
                      <button name='Remove_Item' class='btn btn-sm btn-outline-danger'>XÓA</button>
                      <input type='hidden' name='Item_Name' value='" . htmlspecialchars($value['Item_Name']) . "'>
                    </form>
                  </td>
                </tr>";
              }
            } else {
              echo "<tr><td colspan='6' class='text-center py-5 text-muted fs-4'>Giỏ hàng của bạn đang trống.</td></tr>";
            }
            ?>
          </tbody>
        </table>

      </div>

      <div class="col-lg-3">
        <div class="border bg-light rounded p-4 shadow-sm">
          <h4>Tổng Cộng:</h4>
          <h5 class="text-end fw-bold text-primary" id="gtotal">0 $</h5>
          <br>

          <?php
          if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
          ?>
            <form action="purchase.php" method="POST">

              <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="full_name" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="tel" name="phone_no" class="form-control" required pattern="[0-9]{9,11}">
              </div>
              <div class="mb-3">
                <label class="form-label">Địa chỉ giao hàng</label>
                <input type="text" name="address" class="form-control" required>
              </div>

              <div class="form-check">
                <input class="form-check-input" type="radio" name="pay_mode" value="COD" id="flexRadioDefault2" checked>
                <label class="form-check-label" for="flexRadioDefault2">
                  Thanh toán khi nhận hàng (COD)
                </label>
              </div>
              <br>
              <button class="btn btn-primary btn-block w-100" name="purchase">Xác nhận đặt hàng</button>
            </form>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>

  <!-- footer section -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <script>
    var gt = 0;
    var iprice = document.getElementsByClassName('iprice');
    var iquantity = document.getElementsByClassName('iquantity');
    var itotal = document.getElementsByClassName('itotal');
    var gtotal = document.getElementById('gtotal');

    function subTotal() {
      gt = 0;
      for (let i = 0; i < iprice.length; i++) {
        let subtotal = (iprice[i].value) * (iquantity[i].value);
        itotal[i].innerHTML = subtotal.toLocaleString('vi-VN') + " $";
        gt += subtotal;
      }
      gtotal.innerText = gt.toLocaleString('vi-VN') + " $";
    }
    subTotal();
  </script>

</body>

</html>