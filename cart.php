
    <?php
    session_start();
    if(!isset($_SESSION['cart'])){
    $_SESSION['cart']=[];
    }
    $service_name = $_POST['SName'];
    $service_price = $_POST['SPrice'];
    $service_quantity = $_POST['SQuantity'];
    if (isset($_POST['add_to_cart'])) {
        $check_service = array_column($_SESSION['cart'], 'ServiceName');
        if (in_array($service_name, $check_service)) {
            echo "
            <script>alert('Service Already Added');
            window.location.href='booking.php';</script>
            ";
        } else {

            $_SESSION['cart'][] = array(
                'ServiceName' => $service_name,
                'ServicePrice' => $service_price,
                'ServiceQuantity' => $service_quantity
            );
            header("location:viewcart.php");
        }
    }

    // Delete Service From Cart
    if (isset($_POST['delete'])) {
        foreach ($_SESSION['cart'] as $key => $value) {
            if ($value['ServiceName'] === $_POST['item']) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                echo "<script>alert('Item Removed');</script>";
                header('location:viewcart.php');
            }
        }
    }
    // Update Service In Cart
    if (isset($_POST['update'])) {
        foreach ($_SESSION['cart'] as $key => $value) {
            if ($value['ServiceName'] === $_POST['item']) {
                $_SESSION['cart'][$key]=array(
                    'ServiceName' => $service_name,
                    'ServicePrice' => $service_price,
                    'ServiceQuantity' => $service_quantity
                );
                header("location:viewcart.php");
                
            }
        }
    }

    ?>
    