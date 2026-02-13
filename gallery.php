<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Singh Tent House</title>
    <?php
    include 'link.php';
    include 'connection.php'
    ?>
</head>

<body>
    <!-- Header Start -->
    <?php
    include 'navbar.php';
    ?>
    <!-- Header Ends -->
    <!-- Welcome Text -->
    <h1 class="text-center text-success"style="font-family: cursive; font-weight:bold;"><u>Welcome To Our Gallery</u> </h1>
    <!-- welcome Text -->
    <!-- Gallery Starts -->


    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
            <?php
        $sql = "SELECT * FROM insert_image order by rand() limit 0,5";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    
                    ?>
                    <td><img class="img-fluid" style="width:100%; object-fit:cover;" src="image/<?php echo $row['image']; ?>" alt="Card image cap"></td>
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
                <?php echo "No image found <br> Please Insert Images"; ?>
                </h1>
                <?php
            }
        } else {
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }
        
        
        ?>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
            <?php
        $sql = "SELECT * FROM insert_image order by rand() limit 5,5";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    
                    ?>
                    <td><img class="img-fluid" style="width:100%; object-fit:cover;" src="image/<?php echo $row['image']; ?>" alt="Card image cap"></td>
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
                <?php echo "No image found <br> Please Insert Images"; ?>
                </h1>
                <?php
            }
        } else {
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }
        
        
        ?>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
            <?php
        $sql = "SELECT * FROM insert_image order by rand() limit 10,5";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    
                    ?>
                    <td><img class="img-fluid" style="width:100%; object-fit:cover;" src="image/<?php echo $row['image']; ?>" alt="Card image cap"></td>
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
                <?php echo "No image found <br> Please Insert Images"; ?>
                </h1>
                <?php
            }
        } else {
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }
        ?>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-6">
            <?php
        $sql = "SELECT * FROM insert_image order by rand() limit 15,5";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    
                    ?>
                    <td><img class="img-fluid" style="width:100%; object-fit:cover;" src="image/<?php echo $row['image']; ?>" alt="Card image cap"></td>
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
                <?php echo "No image found <br> Please Insert Images"; ?>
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
        </div>
    </div>
    <!-- Gallery Ends -->
    <!-- Footer Start -->
    <?php
    include 'footer.php';
    ?>
    <!-- Footer Ends -->
    <!-- End of .container -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
</body>

</html>