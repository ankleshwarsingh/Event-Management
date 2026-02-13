<!-- Navbar Start -->
<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    echo "You Are Logged Out";
    header('location:admin_login.php');
}
include 'link.php'
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

</head>

<body>
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg navbar-light" style="background-color: rgb(255, 102, 0);">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-lg navbar-dark">
                    <h1 class="text-light" style="font-family: cursive;">Admin Dashboard</h1>

                    <ul class="navbar-nav me-auto">

                        <?php
                        if (!isset($_SESSION['admin_username'])) {
                            echo "<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome Guest</a>
                </li>";
                        } else {
                            echo "<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome " . $_SESSION['admin_username'] . "</a>
                </li>";
                        }
                        if (!isset($_SESSION['admin_username'])) {
                            echo "<li class='nav-item'>
                    <a class='nav-link' href='admin_login.php'>Login</a>
                </li>";
                        } else {
                            echo "<li class='nav-item'>
                    <a class='nav-link' href='admin_logout.php'>Logout</a>
                </li>";
                        }
                        ?>
                    </ul>
                </nav>
            </div>
        </nav>
        <div class="bg-light">
            <h2 class="text-center" style="font-family: cursive;">Manage Details</h2>
        </div>
        <div class="col-md-12 bg-secondary p-1 d-flex align-items-center">
            <div class="p-3">
                <a href="admin_dashboard.php?insert_category"><img src="Image/g2.jpg" alt="" class="admin-image" style="width:100; object-fit:cover;"></a>
                <p class="text-light text-center"><?php echo $_SESSION['admin_username']?></p>
            </div>
            <div class="button text-center">
                <button><a href="admin_dashboard.php?insert_category" class="nav-link text-light bg-info my-1">Insert Image Category</a></button>
                <button><a href="admin_dashboard.php?insert_image" class="nav-link text-light bg-info my-1">Insert Image</a></button>
                <button><a href="admin_dashboard.php?inserted_images" class="nav-link text-light bg-info my-1">Inserted Images</a></button>
                <button><a href="admin_dashboard.php?insert_services" class="nav-link text-light bg-info my-1">Insert Services</a></button>
                <button><a href="admin_dashboard.php?inserted_services" class="nav-link text-light bg-info my-1">Inserted Services</a></button>
                <button><a href="admin_dashboard.php?service_booking" class="nav-link text-light bg-info my-1">Insert Booking Detail</a></button>
                <button><a href="admin_dashboard.php?inserted_detail" class="nav-link text-light bg-info my-1">Inserted Details</a></button>
                
                <button><a href="admin_dashboard.php?all_orders" class="nav-link text-light bg-info my-1">All Booking</a></button>
                <button><a href="#" class="nav-link text-light bg-info my-1">All Payments</a></button>
            </div>
        </div>
        <div class="container my-3">
            <?php
            if (isset($_GET['insert_category'])) {
                include('insert_categories.php');
            }
            if (isset($_GET['insert_image'])) {
                include('insert_image.php');
            }
            if (isset($_GET['inserted_images'])) {
                include('inserted_images.php');
            }
            if (isset($_GET['insert_services'])) {
                include('insert_services.php');
            }
            if (isset($_GET['view_services'])) {
                include('view_services.php');
            }
            if (isset($_GET['service_booking'])) {
                include('service_booking.php');
            }
            if (isset($_GET['inserted_detail'])) {
                include('inserted_details.php');
            }
            if (isset($_GET['inserted_services'])) {
                include('inserted_services.php');
            }
            if (isset($_GET['all_orders'])) {
                include('all_orders.php');
            }
            ?>
        </div>

        <!-- Navbar Ends -->
        <?php
        include 'footer.php';
        ?>
    </div>
    
</body>

</html>