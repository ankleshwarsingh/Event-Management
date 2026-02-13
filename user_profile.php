
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>User Profile</title>
    <?php include 'links.php' ?>
    <?php include 'connection.php' ?>
</head>

<body class="bg-light">


    </div>
    <?php
    include 'navbar.php';
    if (isset($_POST['submit'])) {
        $username = mysqli_real_escape_string($con, $_POST['username']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
        $password = mysqli_real_escape_string($con, $_POST['password']);
        $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);
        $image = mysqli_real_escape_string($con, $_POST['image']);

        $pass = password_hash($password, PASSWORD_BCRYPT);
        $cpass = password_hash($cpassword, PASSWORD_BCRYPT);
        $emailquery = "select * from registration where email='$email'";
        $query = mysqli_query($con, $emailquery);
        $emailcount = mysqli_num_rows($query);
        if ($emailcount > 0) {
    ?>
            <script>
                alert("Email Already Exist");
            </script>
            <?php
        } else {
            if ($password === $cpassword) {

                $insertquery = "insert into registration(username, email, mobile, password, cpassword, image) values('$username','$email','$mobile','$pass','$cpass','$image')";
                $iquery = mysqli_query($con, $insertquery);
            ?>
                <script>
                    alert("Registered Successfully");
                </script>
            <?php
            } else {
            ?>
                <script>
                    alert("Password is not matching");
                </script>
    <?php
            }
        }
    }
    ?>





    <!-- <div class="container-fluid bg-warning pb-5 pt-3" style="height: 100%;"> -->
    <div class="container-fluid d-flex justify-content-center content-align-center pt-3 pb-2">
        <div class="row border container bg-warning py-4">
            <div class="col-md-6 ">
                <div><img style="width: 100%;" src="image/wed.jpeg" alt=""></div>
            </div>
            <div class="col-md-6 content-align-center justify-content-center">
                <h1 class="text-center pt-5 text-info">Your Profile</h1>
                <hr class="my-4" style="width: 340px;">

                <?php 
                if($image==NULL)
                {
                    ?>
                    <span class='row justify-content-center pb-4'>
                <img src="image/harsh shreya.jpeg" style="width:100px; height:100px;" alt="error 404" class="rounded-circle">
                </span>
                <?php
                }
                else{
                    ?>
                    <div class="mb-3">
                <label for="formFile" class="form-label">Choose Your Profile Image</label>
                <input class="form-control" type="file" id="formFile">
                </div>
                <?php }
                
                

?>

                <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-user"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="username" value="" placeholder="Full Name" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-envelope"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="email" value="" placeholder="Email Address" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-phone"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="mobile" value="" placeholder="Mobile Number" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    
                    <div class="row justify-content-center">
                        <div class="input-group mb-3 mt-2 justify-content-md-center">
                            <button type="submit" name="submit" value="" class="btn btn-success btn-lg" style="width: 340px;">Update Details</button>
                        </div>
                    </div>
                </form>

            </div>

        </div>
    </div>
   <?php include 'footer.php' ?> 
</body>

</html>