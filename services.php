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

    <!-- Header Start -->
    <?php
    include 'navbar.php';
    ?>
    <!-- Header Ends -->
    <div class="container">
        <h1 class="text-center text-success mt-3">All Services Are Here</h1>
        <?php
        $sql = "SELECT * FROM services";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                echo '<table class="table table-bordered table-striped">';
                echo '<thead class="">';
                echo '<tr>';
                echo '<th scope="col">Sr. No.</th>';
                echo '<th scope="col">All Services</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    echo '<th>' . $row['service_id'] . '</th>';
                    echo '<td>' . $row['service_title'] . '</td>';
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
                // Free result set
                mysqli_free_result($result);
            } else {
                echo "No records found";
            }
        } else {
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }

        // Close connection
        mysqli_close($con);
        ?>

    </div>

    <!-- Footer Start -->
    <?php
    include 'footer.php';
    ?>
    <!-- Footer Ends -->
    <!-- End of .container -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

</body>

</html>