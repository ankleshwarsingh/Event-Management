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
        
        <?php
        $sql = "SELECT * FROM book_services";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                echo '<h1 class="text-center text-success mt-3" style="font-family: monotype corsiva;">Inserted Booking Details Are Here</h1>';
                echo '<table class="table table-striped">';
                echo '<thead>';
                echo '<tr>';
                echo '<th scope="col">id</th>';
                echo '<th scope="col">Title</th>';
                echo '<th scope="col">Description</th>';
                echo '<th scope="col">Small Description</th>';
                echo '<th scope="col">Type</th>';
                echo '<th scope="col">Keywords</th>';
                echo '<th scope="col">Image</th>';
                echo '<th scope="col">Price INR</th>';
                echo '<th scope="col">Discount</th>';
                echo '<div><th scope="col">Update</th><th scope="col">Delete</th></div>';
                // echo '<th scope="col">Update</th>';
                // echo '<th scope="col">Delete</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    echo '<th>' . $row['id'] . '</th>';
                    echo '<td>' . $row['service_title'] . '</td>';
                    echo '<td>' . $row['description'] . '</td>';
                    echo '<td>' . $row['small_description'] . '</td>';
                    echo '<td>' . $row['service_type'] . '</td>';
                    echo '<td>' . $row['service_keywords'] . '</td>';
                    ?>
                    <td><img style="height: 100px; width:100px; object-fit:cover;" src="image/<?php echo $row['service_image1']; ?>" ></td>
                    <?php
                    echo '<td>' . $row['service_price'] . '</td>';
                    echo '<td>' . $row['service_discount']. '%' . '</td>';
                    ?>
                    <td><a href="update_inserted_booking_details.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="bottom" title="Update"><i class="fa fa-edit text-success"></i></a></td>
                    <td><a href="delete_inserted_booking_details.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash text-danger"></i></a></td>
                    <?php
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
                // Free result set
                mysqli_free_result($result);
            } else {
                ?>
                <h1 class='text-center text-danger'style='font-family: monotype corsiva'>
                <?php echo "No records found <br> Please Insert Booking Details"; ?>
                </h1>
                <?php
                
            }
        } else {
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }
        // Close connection
        mysqli_close($con);
        ?>
    </div>

</body>

</html>