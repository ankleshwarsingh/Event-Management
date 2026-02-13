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
            <!-- Show Details Start -->
<div class="col-md-10">
<div class="row">
    <?php
    $serviceid = '';
    if(isset($_GET['id'])){
        $serviceid = $_GET['id'];
    }
    ?>
    <?php
                    if (!isset($_GET['services'])) {
                        $sql = "select * from book_services where id=$serviceid";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <h1 style="font-family: Georgia, serif;" class='text-center'><?php echo $row['service_title']; ?></h1>
                            <div class='col-md-4 mb-2'>
                            <img class="img-fluid" style="width:100%;height:100%; object-fit:cover;" src="image/<?php echo $row['service_image1']; ?>" alt="Card image cap">
                            </div>
                            
                            <div class='col-md-4 mb-2'>
                            <img class="img-fluid" style="width:100%;height:100%; object-fit:cover;" src="image/<?php echo $row['service_image2']; ?>" alt="Card image cap">
                            </div>
                            <div class='col-md-4 mb-2'>
                            <img class="img-fluid" style="width:100%;height:100%; object-fit:cover;" src="image/<?php echo $row['service_image3']; ?>" alt="Card image cap">
                            </div>
                            <h4>Description:</h4>
                <p><?php echo $row['description']; ?></p>
                <div>
                <h4 style="display: inline-block">Price:</h4>
                <h5 style="display: inline-block" class='text-danger'><?php echo $row['service_price']; ?>/-</h5>
                </div>
<div>
                <h4 style="display: inline-block">Discount:</h4>
                <h5 class='text-danger' style="display: inline-block"><span>(<?php echo $row['service_discount']; ?>% off)</span></h5>
                </div>
<div>
                <h4 style="display: inline-block">Rating:</h4>
                <h6 style="display: inline-block" class="badge badge-success">4.4 <i class="fa fa-star"></i></h6>
                </div>
                <div>
                <input style="display: inline-block" type="number" name="SQuantity" value=''min='1' placeholder="Quantity" required>
                <input style="display: inline-block" type="submit" name="add_to_cart" class="btn btn-danger text-white" value="Add To Cart">
                </div>
                    <?php
                        }
                    }
                    ?>
                    </div>
    </div>
    </div>
    </div>
    <?php
    include 'footer.php';
    ?>
</body>

</html>