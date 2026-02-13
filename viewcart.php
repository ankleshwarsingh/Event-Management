<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singh Event Planner</title>
    <?php include 'link.php';
    include 'connection.php'; ?>
</head>

<body>
    <?php

    include 'navbar.php';
    ?>


    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center bg-light mb-3 rounded">
                <h1 class="text-primary" style="font-family: cursive;"><b>My cart</b></h1>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row justify-content-around">
            <div class="col-sm-12 col-md-6 col-lg-9">
                <table class="table text-center table-border ">
                    <thead class="bg-warning text-white fs-5" style="font-family: cursive;">
                        <th>Serial no.</th>
                        <th>Product Name</th>
                        <th>Product Price</th>
                        <th>Product Quantity</th>
                        <th>Total Price</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </thead>
                    <tbody>
                        <?php
                        $stotal = 0;
                        $total = 0;
                        $i=0;

                        if (isset($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $key => $value) {
                                $stotal = $value['ServicePrice'] * $value['ServiceQuantity'];
                                $total += $value['ServicePrice'] * $value['ServiceQuantity'];
                                $i =$key+1;
                                echo "
                                <form action='cart.php' method='POST'>
                                <tr>
                                <td>$i</td>
                                <td><input type='hidden' name = 'SName' value = '$value[ServiceName]'>$value[ServiceName]</td>
                                <td><input type='hidden' name = 'SPrice' value = '$value[ServicePrice]'>$value[ServicePrice]/-</td>
                                <td><input class='text-center' type='number' name = 'SQuantity' value = '$value[ServiceQuantity]' min='1'></td>
                                <td>$stotal/-</td>
                                <td><button name='update' class='btn-success'>Update</button></td>
                                <td><button name='delete' class='btn-danger'>Delete</button></td>
                                <td><input type='hidden' name='item' value='$value[ServiceName]'></td>
                                </tr>
                                </form>
                                ";
                            }
                        }
                        ?>

                    </tbody>
                </table>

            </div>
            <div class="col-lg-3">
            <div class="border bg-light rounded p-4">
            <h3 class="text-center" style="font-family: cursive; font-weight:bold;">TOTAL</h3>
            <h1 class="bg-danger text-center text-white"><?php echo number_format($total,2)?>/-</h1>
            <br>
            <?php if(isset($_SESSION['cart'])&& count($_SESSION['cart'])>0){ ?>
            <form action="all_booking.php" method="POST">
            <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Phone number</label>
            <input type="number" name="phone_no" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" class="form-control" required>
            </div>
            <div class="form-group">
            <label>Event Date</label>
            <input type="date" name="eventDate" class="form-control" required>
            </div>

            <div class="form-check">
            <input class="form-check-input" type="radio" name="pay_mode" value="COD" id="flexRadioDefault2">
            <label class="form-check-label" for="flexRadioDefault2">Cash On Delivery</label>
            </div>
            <br>
            <button class="btn btn-primary btn-block" name="book_now">Make Purchase</button>
            </form>
            <?php } ?>
            </div>

            </div>

        </div>


    </div>

</body>

</html>