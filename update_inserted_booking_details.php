<?php
include 'link.php';
include 'connection.php';
if (isset($_POST['insert_service'])) {
    $service_title = $_POST['service_title'];
    $description = $_POST['description'];
    $small_description=$_POST['small_description'];
    $service_keywords = $_POST['service_keywords'];
    $service_type = $_POST['service_type'];
    $service_price = $_POST['service_price'];
    $service_discount = $_POST['service_discount'];

    // Accessing Images
    $service_image1 = $_FILES['service_image1']['name'];
    $service_image2 = $_FILES['service_image2']['name'];
    $service_image3 = $_FILES['service_image3']['name'];
    // Accessing Image Temp Name
    $tmp_image1 = $_FILES['service_image1']['tmp_name'];
    $tmp_image2 = $_FILES['service_image2']['tmp_name'];
    $tmp_image3 = $_FILES['service_image3']['tmp_name'];

    // Checking Empty Condition
    if ($service_title == '' or $description == '' or $small_description == '' or $service_keywords == '' or $service_type == '' or $service_price == ''
    or $service_discount == '' or $service_image1 == '' or $service_image2 == '' or $service_image3 == '') {
        echo "<script>alert('Please Fill All The Available Fields')</script>";
        exit();
    } else {
        move_uploaded_file($tmp_image1, "image/$service_image1");
        move_uploaded_file($tmp_image2, "image/$service_image2");
        move_uploaded_file($tmp_image3, "image/$service_image3");
        // Insert Query
        $insert_services = "insert into book_services (service_title,description,small_description,service_keywords,service_type,service_image1,service_image2,service_image3,service_price,service_discount) values ('$service_title','$description','$small_description','$service_keywords','$service_type','$service_image1','$service_image2','$service_image3','$service_price','$service_discount')";
        $result_query = mysqli_query($con, $insert_services);
        if ($result_query) {
            echo "<script>alert('Service Inserted Successfully')</script>";
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Service Booking Admin</title>
    

</head>

<body class="bg-light">
    <div class="container">



    
        <h1 class="text-center text-success mt-3" style="font-family: monotype corsiva;">Insert Service Booking Details</h1>
        <div class="row justify-content-center">
            <form action="" method="POST" enctype="multipart/form-data" class="">
                <!-- Title -->
                <div class="form-outline mb-4">
                    <lable for="service_title" class="form-lable">Service Title</lable>
                    <input type="text" name="service_title" id="service_title" class="form-control" placeholder="Enter Service Title" autocomplete="off" required>
                </div>
                <!-- Description -->
                <div class="form-outline mb-4">
                    <lable for="description" class="form-lable">Service Description</lable>
                    <input type="text" name="description" id="description" class="form-control" placeholder="Enter Service Description" autocomplete="off" required>
                </div>
                <!-- Small Description -->
                <div class="form-outline mb-4">
                    <lable for="small_description" class="form-lable">Service Small Description</lable>
                    <input type="text" name="small_description" id="small_description" class="form-control" placeholder="Enter Service Small Description" autocomplete="off" required>
                </div>
                <!-- keywords -->
                <div class="form-outline mb-4">
                    <lable for="service_keywords" class="form-lable">Service Keywords</lable>
                    <input type="text" name="service_keywords" id="service_keywords" class="form-control" placeholder="Enter Service Keywords" autocomplete="off" required>
                </div>

                <!-- Service Type -->
                <div class="form-outline mb-4">
                    <select name="service_type" id="" class="form-select">
                        <option value="">Select Service Type</option>
                        <?php
                        $select_query = "Select * from services";
                        $result_query = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {
                            $service_id = $row['service_id'];
                            $service_title = $row['service_title'];
                            // $service_id = $row['service_id'];
                            echo "<option value='$service_id'>$service_title</option>";
                        }
                        ?>
                    </select>
                </div>
                <!-- Image 1-->
                <div class="form-outline mb-4">
                    <lable for="service_image1" class="form-lable">Service Image 1</lable>
                    <input type="file" name="service_image1" id="service_image1" class="form-control" required>
                </div>
                <!-- Image 2-->
                <div class="form-outline mb-4">
                    <lable for="service_image2" class="form-lable">Service Image 2</lable>
                    <input type="file" name="service_image2" id="service_image2" class="form-control" required>
                </div>
                <!-- Image 3-->
                <div class="form-outline mb-4">
                    <lable for="service_image3" class="form-lable">Service Image 3</lable>
                    <input type="file" name="service_image3" id="service_image3" class="form-control" required>
                </div>
                <!-- Price -->
                <div class="form-outline mb-4">
                    <lable for="service_price" class="form-lable">Service Price</lable>
                    <input type="text" name="service_price" id="service_price" class="form-control" placeholder="Enter Service Price" autocomplete="off" required="required">
                </div>
                <div class="form-outline mb-4">
                    <lable for="service_discount" class="form-lable">Discount in %</lable>
                    <input type="text" name="service_discount" id="service_discount" class="form-control" placeholder="Enter Service Price" autocomplete="off" required="required">
                </div>
                <!-- Button -->
                <div class="form-outline mb-4">
                    <input type="submit" name="insert_service" class="btn btn-success mb-3 px-3"  value="Update Service">
                </div>
            </form>
        </div>
    </div>
</body>

</html>