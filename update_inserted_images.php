<?php
include 'link.php';
include 'connection.php';
if (isset($_POST['insert_image'])) {
    $image_cat = $_POST['image_category'];

    // Accessing Images
    $image = $_FILES['image']['name'];
    // Accessing Image Temp Name
    $tmp_image = $_FILES['image']['tmp_name'];

    // Checking Empty Condition
    if ($image_cat == '' or $image == '') {
        echo "<script>alert('Please Fill All The Available Fields')</script>";
        exit();
    } else {
        move_uploaded_file($tmp_image, "image/$image");
        // Insert Query
        $insert_image = "insert into insert_image (image_cat, image) values ('$image_cat','$image')";
        $result_query = mysqli_query($con, $insert_image);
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
        <h1 class="text-center text-success mt-3" style="font-family: monotype corsiva;">Change Image</h1>
        <div class="row justify-content-center">
            <form action="" method="POST" enctype="multipart/form-data" class="">
                
                <!-- Image Category -->
                <div class="form-outline mb-4">
                    <select name="image_category" id="" class="form-select">
                        <option value="">Select Image Category</option>
                        <?php
                        $select_query = "Select * from categories";
                        $result_query = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {
                            $cat_title = $row['cat_title'];
                            // $cat_id = $row['cat_id'];
                            echo "<option value='$cat_title'>$cat_title</option>";
                        }
                        ?>
                    </select>
                </div>
                <!-- Image 1-->
                <div class="form-outline mb-4">
                    <lable for="image" class="form-lable">Select Image</lable>
                    <input type="file" name="image" id="image" class="form-control" required>
                </div>
                <!-- Button -->
                <div class="form-outline mb-4">
                    <input type="submit" name="insert_image" class="btn btn-success mb-3 px-3"  value="Update Changes">
                </div>
            </form>
        </div>
    </div>
</body>
</html>