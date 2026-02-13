<?php
include 'link.php';
include 'connection.php';
if (isset($_POST['insert_testomonial'])) {
    $groom_name = $_POST['groom_name'];
    $bride_name = $_POST['bride_name'];
    $detail = $_POST['detail'];

    // Accessing Images
    $testomonial_image = $_FILES['testomonial_image']['name'];
    // Accessing Image Temp Name
    $tmp_testomonial_image = $_FILES['testomonial_image']['tmp_name'];

    // Checking Empty Condition
    if ($groom_name == '' or $bride_name == '' or $detail == '' or $testomonial_image == '' ) {
        echo "<script>alert('Please Fill All The Available Fields')</script>";
        exit();
    } else {
        move_uploaded_file($tmp_testomonial_image, "image/$testomonial_image");
        // Insert Query
        $insert_testomonial = "insert into testomonial (groom_name,bride_name,image,detail) values ('$groom_name','$bride_name','$testomonial_image','$detail')";
        $result_query = mysqli_query($con, $insert_testomonial);
        if ($result_query) {
            echo "<script>alert('Testomonial Inserted Successfully')</script>";
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Singh Event Planner</title>
    

</head>

<body class="bg-light">
<?php include 'navbar.php' ?>
    <div class="container">
        <h1 class="text-center text-success mt-3" style="font-family: monotype corsiva;">Write Your Review</h1>
        <div class="row justify-content-center">
            <form action="" method="POST" enctype="multipart/form-data" class="">
                <!-- Groom Name -->
                <div class="form-outline mb-4">
                    <lable for="groom_name" class="form-lable">Groom Name</lable>
                    <input type="text" name="groom_name" id="groom_name" class="form-control" placeholder="Enter Groom Name" autocomplete="off" required>
                </div>
                <!-- Bride Name -->
                <div class="form-outline mb-4">
                    <lable for="bride_name" class="form-lable">Bride Name</lable>
                    <input type="text" name="bride_name" id="bride_name" class="form-control" placeholder="Enter Bride Name" autocomplete="off" required>
                </div>
                <!-- Detail -->
                <div class="form-outline mb-4">
                    <lable for="detail" class="form-lable">Review</lable>
                    <input type="text" name="detail" id="detail" class="form-control" placeholder="ReviewHere" autocomplete="off" required>
                </div>
                
                <!-- Image-->
                <div class="form-outline mb-4">
                    <lable for="testomonial_image" class="form-lable">Bride + Groom Image</lable>
                    <input type="file" name="testomonial_image" id="testomonial_image" class="form-control" required>
                </div>
               
                <!-- Button -->
                <div class="form-outline mb-4">
                    <input type="submit" name="insert_testomonial" class="btn btn-success mb-3 px-3"  value="Insert Testomonial">
                </div>
            </form>
        </div>
    </div>
    <?php include 'footer.php' ?>
</body>

</html>