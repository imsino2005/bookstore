<?php
session_start();

// Include database connection
include('db_connection.php');

if (mysqli_connect_error()) {
    echo "
        <script>
        alert('Kết nối đến máy chủ thất bại. Vui lòng thử lại sau!');
        window.location.href='mycart.php';
        </script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['purchase'])) {
        // Chuẩn bị câu lệnh insert vào bảng order_manager
        $query1 = "INSERT INTO `order_manager` (`Full_Name`, `Phone_No`, `Address`, `Pay_Mode`) VALUES (?, ?, ?, ?)";
        $stmt1 = mysqli_prepare($conn, $query1);

        if ($stmt1) {
            mysqli_stmt_bind_param($stmt1, "ssss", $_POST['full_name'], $_POST['phone_no'], $_POST['address'], $_POST['pay_mode']);

            if (mysqli_stmt_execute($stmt1)) {
                $Order_Id = mysqli_insert_id($conn);

                // Chuẩn bị câu lệnh insert chi tiết đơn hàng vào user_orders
                $query2 = "INSERT INTO `user_orders` (`Order_Id`, `Item_Name`, `Price`, `Quantity`) VALUES (?, ?, ?, ?)";
                $stmt2 = mysqli_prepare($conn, $query2);

                if ($stmt2) {
                    mysqli_stmt_bind_param($stmt2, "isii", $Order_Id, $Item_Name, $Price, $Quantity);

                    foreach ($_SESSION['cart'] as $keys => $values) {
                        $Item_Name = $values['Item_Name'];
                        $Price     = $values['Price'];
                        $Quantity  = $values['Quantity'];
                        mysqli_stmt_execute($stmt2);
                    }

                    // Xóa giỏ hàng sau khi đặt hàng thành công
                    unset($_SESSION['cart']);

                    echo "
                        <script>
                        alert('Đơn hàng đã được đặt thành công! Cảm ơn bạn đã mua sắm.');
                        window.location.href='index.php';
                        </script>";
                } else {
                    echo "
                        <script>
                        alert('Lỗi chuẩn bị truy vấn SQL: " . mysqli_error($conn) . "');
                        window.location.href='mycart.php';
                        </script>";
                }
            } else {
                echo "
                    <script>
                    alert('Lỗi thực thi SQL: " . mysqli_error($conn) . "');
                    window.location.href='mycart.php';
                    </script>";
            }

            mysqli_stmt_close($stmt1);
            if (isset($stmt2)) mysqli_stmt_close($stmt2);
        } else {
            echo "
                <script>
                alert('Lỗi chuẩn bị truy vấn SQL: " . mysqli_error($conn) . "');
                window.location.href='mycart.php';
                </script>";
        }
    }
}

mysqli_close($conn);
?>