<?php
session_start();
include 'connection.php';
include 'link.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['book_now'])) {
        $FullName = $_POST['fullname'];
        $PhoneNo = $_POST['phone_no'];
        $Address = $_POST['address'];
        $EventDate = $_POST['eventDate'];
        $PayMode = $_POST['pay_mode'];
        $insert_booking_details = "insert into all_bookings (Full_Name,Phone_No,Address,Event_Date,Pay_Mode) values ('$FullName','$PhoneNo','$Address','$EventDate','$PayMode')";
        if (mysqli_query($con, $insert_booking_details)) {
            $Order_Id = mysqli_insert_id($con);
            $insert_booking_details2 = "INSERT INTO `user_orders`(`Order_id`, `Service_Name`, `Price`, `Quantity`) VALUES (?,?,?,?)";
            $stmt = mysqli_prepare($con, $insert_booking_details2);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "isii", $Order_Id, $service_name, $service_price, $service_quantity);
                foreach($_SESSION['cart'] as $key => $value) {
                    $service_name = $value['ServiceName'];
                    $service_price = $value['ServicePrice'];
                    $service_quantity = $value['ServiceQuantity'];
                    mysqli_stmt_execute($stmt);
                }
                unset($_SESSION['cart']);
                echo "<script>alert('Booking Successfull');
            window.location.href='booking.php';
            </script>";
            } else {
                echo "<script>alert('SQL Query Prepare Error');
            window.location.href='viewcart.php';
            </script>";
            }
        } else {
            echo "<script>alert('SQL Error');
            window.location.href='viewcart.php';
            </script>";
        }
    }
}
