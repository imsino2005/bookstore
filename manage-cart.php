<?php
session_start();

// Hàm thêm sản phẩm vào giỏ hàng
function addToCart($itemName, $price)
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Kiểm tra sản phẩm đã tồn tại trong giỏ chưa (dựa trên tên)
    $itemIndex = array_search($itemName, array_column($_SESSION['cart'], 'Item_Name'));

    if ($itemIndex !== false) {
        // Đã có trong giỏ → thông báo và quay về trang chủ
        echo "<script>alert('Sản phẩm đã được thêm vào giỏ hàng trước đó!'); window.location.href='index.php';</script>";
        exit();
    } else {
        // Thêm mới vào giỏ
        $_SESSION['cart'][] = [
            'Item_Name' => htmlspecialchars($itemName),
            'Price'     => floatval($price),
            'Quantity'  => 1
        ];
        // Chuyển hướng về trang chủ (hoặc có thể về mycart.php nếu bạn muốn)
        header("Location: index.php");
        exit();
    }
}

// Hàm xóa sản phẩm khỏi giỏ hàng
function removeItem($itemName)
{
    if (!isset($_SESSION['cart'])) {
        header("Location: mycart.php");
        exit();
    }

    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['Item_Name'] === $itemName) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Đánh lại chỉ số mảng
            // Có thể thêm thông báo nếu muốn
            // echo "<script>alert('Đã xóa sản phẩm khỏi giỏ hàng!');</script>";
            header("Location: mycart.php");
            exit();
        }
    }
}

// Hàm cập nhật số lượng sản phẩm
function modifyQuantity($itemName, $newQuantity)
{
    if (!isset($_SESSION['cart'])) {
        header("Location: mycart.php");
        exit();
    }

    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['Item_Name'] === $itemName) {
            $newQty = intval($newQuantity);
            if ($newQty > 0) {
                $_SESSION['cart'][$key]['Quantity'] = $newQty;
            } else {
                // Nếu số lượng <= 0, xóa sản phẩm
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
            }
            header("Location: mycart.php");
            exit();
        }
    }
}

// Xử lý các yêu cầu POST từ form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['Add_To_Cart'])) {
        addToCart($_POST['Item_Name'], $_POST['Price']);
    }

    if (isset($_POST['Remove_Item'])) {
        removeItem($_POST['Item_Name']);
    }

    if (isset($_POST['Mod_Quantity'])) {
        modifyQuantity($_POST['Item_Name'], $_POST['Mod_Quantity']);
    }
}
?>