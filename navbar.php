<!-- Navbar Start -->
<?php
session_start();
// if (!isset($_SESSION['username'])) {
//     echo "You Are Logged Out";
//     header('location:login.php');
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singh Event Planner</title>
    <style>
        #navbarSupportedContent:hover{
            color:green;
        }
    </style>
</head>

<body>
<?php
$count = 0;
if(isset($_SESSION['cart'])){
    $count = count($_SESSION['cart']);

}
?>

    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg" style="background-color: rgb(255, 102, 0);">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php" style="color: yellow; font-family: Georgia, 'Times New Roman', Times, serif;">
                    <img src="logo.png" alt="Bootstrap" width="30" height="30">SINGH EVENT PLANNER</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="index.php" style="color: white;">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="gallery.php" style="color: white;">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="pricing.php" style="color: white;">Pricing</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="services.php" style="color: white;">Services</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link" href="booking.php" style="color: white;">Booking</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="testimonials.php" style="color: white;">Testimonials</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="aboutus.php" style="color: white;">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contactus.php" style="color: white;">Contact Us</a>
                        </li>
                        
                    </ul>
                    <nav class="navbar navbar-expand-lg navbar-dark">
                        <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                        <h3>
                            <a class="nav-link" href="viewcart.php" style="color: white;"><i class="fa fa-shopping-cart"></i><sup><?php echo $count?></sup></a>
                        
                            </h3></li>
                            <?php
                            
                            
                            if (!isset($_SESSION['username'])) {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome Guest</a>
                </li>";
                            } else {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='user_profile.php'>Welcome " . $_SESSION['username'] . "</a>
                </li>";
                            }
                            if (!isset($_SESSION['username'])) {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='login.php'>Login</a>
                </li>";
                            } else {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='logout.php'>Logout</a>
                </li>";
                            }
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </nav>
        <!-- Navbar Ends -->
    </div>

</body>

</html>