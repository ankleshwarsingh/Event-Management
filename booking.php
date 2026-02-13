<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSS Link -->
    <link rel="stylesheet" href="index.css" type="text/css">
    <?php
    include 'link.php';
    include 'connection.php';
    ?>
    <!-- Owl Carousel2 CDN Start-->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Owl Carousel CDN end -->

</head>

<body>
    <!-- Navbar Starts -->
    <?php
    include 'navbar.php';
    ?>
    <!-- Navbar Ends -->
    <div class="container-fluid">
        <div class="row mt-2">
            <!-- Side Navbar All Services Start -->
            <div class="col-md-2">
                <?php
                $sqli = "SELECT * FROM services";
                // order by rand () limit 0,22
                if ($result = mysqli_query($con, $sqli)) {
                    if (mysqli_num_rows($result) > 0) {
                        echo '<table class="table table-bordered">';
                        echo '<thead class="bg-success text-light">';
                        echo '<tr>';
                        echo '<th scope="col"><a href="booking.php" style="text-decoration: none;" class="text-white">All Services</a></th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody class="bg-info text-light">';
                        while ($row = mysqli_fetch_array($result)) {
                            echo '<tr>';
                            $service_title= $row['service_title'];
                            $service_id= $row['service_id'];
                            echo '<td>' . '<a href="booking.php?services='.$service_id.'" class="text-decoration-none text-light">' . $service_title . '</a>' . '</td>';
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
                    echo "ERROR: Could not able to execute $sqli. " . mysqli_error($con);
                }
                ?>
            </div>
            <!-- Side Navbar All Services Ends -->


            <!-- Main Booking Part Start -->
            <div class="col-md-10">
                <div class="row content-align-center m-auto">
                    <?php
                    if (!isset($_GET['services'])) {
                        $sql = "select * from book_services order by rand() limit 0,8";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                            <div class="col-md-3 col-sm-6 mb-2">
                                <form action="cart.php" method="POST">
                                    <div class="card">
                                        <img class="card-img-top img-fluid" style="height: 300px; object-fit:cover;" src="image/<?php echo $row['service_image1']; ?>" alt="Card image cap">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $row['service_title']; ?></h5>
                                            <p class="card-text"><?php echo $row['description']; ?></p>
                                            <h6 class="price">₹ <?php echo $row['service_price']; ?>/-<span style="color: red;">
                                                    (<?php echo $row['service_discount']; ?>% off)</span></h6>
                                            <h6 class="badge badge-success">4.4 <i class="fa fa-star"></i></h6>
                                            <input type="number" name="SQuantity" value=''min='1' placeholder="Quantity" required>

                                            <input type="hidden" name="SName" id="" value="<?php echo $row['service_title']; ?>">
                                            <input type="hidden" name="SPrice" id="" value="<?php echo $row['service_price']; ?>">

                                            <div>
                                                <a href="viewmore.php?id=<?php echo $row['id']; ?>" name="view_more" class="btn btn-success text-white">View Details</a>
                                                <!-- <a type="submit" name="add_to_cart" class="btn btn-danger text-white">Add To Cart</a> -->
                                                <input type="submit" name="add_to_cart" class="btn btn-danger text-white" value="Add To Cart">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                    <?php
                        }
                    }
                    ?>
                    <!-- Get Unique Services Starts -->
                    <?php
                    if (isset($_GET['services'])) {
                        $service_type = $_GET['services'];
                        $sql = "select * from book_services where service_type=$service_type order by rand () limit 0,8";
                        $result = mysqli_query($con, $sql);
                        $num_of_rows = mysqli_num_rows($result);
                        if ($num_of_rows == 0) {
                            echo "<h2 class='text-center text-primary' style='font-family: monotype corsiva;font-size:50px; text-align: center;'>This Service Is Not Present</h2>";
                        }
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                             <div class="col-md-3 col-sm-6 mb-2">
                                <form action="cart.php" method="POST">
                                    <div class="card">
                                        <img class="card-img-top img-fluid" style="height: 300px; object-fit:cover;" src="image/<?php echo $row['service_image1']; ?>" alt="Card image cap">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo $row['service_title']; ?></h5>
                                            <p class="card-text"><?php echo $row['description']; ?></p>
                                            <h6 class="price">₹ <?php echo $row['service_price']; ?>/-<span style="color: red;">
                                                    (<?php echo $row['service_discount']; ?>% off)</span></h6>
                                            <h6 class="badge badge-success">4.4 <i class="fa fa-star"></i></h6>
                                            <input type="number" name="SQuantity" value=''min='1' placeholder="Quantity" required>

                                            <input type="hidden" name="SName" id="" value="<?php echo $row['service_title']; ?>">
                                            <input type="hidden" name="SPrice" id="" value="<?php echo $row['service_price']; ?>">

                                            <div>
                                                <a href="viewmore.php?id=<?php echo $row['id']; ?>" name="view_more" class="btn btn-success text-white">View Details</a>
                                                <!-- <a type="submit" name="add_to_cart" class="btn btn-danger text-white">Add To Cart</a> -->
                                                <input type="submit" name="add_to_cart" class="btn btn-danger text-white" value="Add To Cart">

                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                    <?php
                        }
                    }
                    ?>
                    <!-- Get Unique Services Ends -->
                </div>
            </div>
            <!-- Main Booking Part Ends -->
        </div>
    </div>

    <?php
    include 'footer.php';
    ?>
</body>

</html>