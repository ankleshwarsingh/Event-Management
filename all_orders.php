<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singh Event Planner</title>
    <?php
    include 'link.php';
    include 'connection.php';
    ?>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="text-success text-center" style="font-family: monotype corsiva;">All Orders Are Here</h1>
                <table class="table text-center table-dark">
                    <thead>
                        <tr>
                            <th scope="col">Order Id</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Phone No.</th>
                            <th scope="col">Address</th>
                            <th scope="col">Event Date</th>
                            <th scope="col">Pay Mode</th>
                            <th scope="col">Orders</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "Select * from all_bookings";
                        $user_result = mysqli_query($con, $query);
                        while ($user_fetch = mysqli_fetch_assoc($user_result)) {
                            echo "<tr>
                        <td>$user_fetch[Order_id]</td>
                        <td>$user_fetch[Full_Name]</td>
                        <td>$user_fetch[Phone_No]</td>
                        <td>$user_fetch[Address]</td>
                        <td>$user_fetch[Event_Date]</td>
                        <td>$user_fetch[Pay_Mode]</td>
                        <td>
                        <table class='table text-center table-dark'>
                    <thead>
                        <tr>
                            <th scope='col'>Service Name</th>
                            <th scope='col'>Price</th>
                            <th scope='col'>Quantity</th>

                        </tr>
                    </thead>
                    <tbody>";
                    $booking_query="Select * from user_orders where Order_id= $user_fetch[Order_id]";
                    $booking_result=mysqli_query($con,$booking_query);
                    while($booking_fetch=mysqli_fetch_assoc($booking_result)){
                        echo"<tr>
                        <td>$booking_fetch[Service_Name]</td>
                        <td>$booking_fetch[Price]</td>
                        <td>$booking_fetch[Quantity]</td>
                        </tr>";
                    }
                            echo "
                    </tbody>
                    </table>
                        
                        </td>

                    </tr>";
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>