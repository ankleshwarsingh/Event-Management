<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    include 'link.php';
    include 'connection.php';
    ?>
</head>
<body>
    <div class="container">  
        <?php
        $sql = "SELECT * FROM services";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                echo '<h1 class="text-center text-success mt-3" style="font-family: monotype corsiva;">All Inserted Services Are Here</h1>';
                echo '<table class="table table-bordered table-striped">';
                echo '<thead class="">';
                echo '<tr>';
                echo '<th scope="col">Sr. No.</th>';
                echo '<th scope="col">All Services</th>';
                echo '<div><th scope="col">Update</th><th scope="col">Delete</th></div>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    echo '<th>' . $row['service_id'] . '</th>';
                    echo '<td>' . $row['service_title'] . '</td>';
                    ?>
                    <td><a href="update_inserted_services.php?id=<?php echo $row['service_id']; ?>" data-toggle="tooltip" data-placement="bottom" title="Update"><i class="fa fa-edit text-success"></i></a></td>
                   <td><a href="delete_inserted_services.php?id=<?php echo $row['service_id']; ?>" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash text-danger"></i></a></td>
                    <?php
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
                // Free result set
                mysqli_free_result($result);
            } else {
                ?>
                <h1 class='text-center text-danger' style='font-family: monotype corsiva'>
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
    <!-- End of .container -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
</body>
</html>