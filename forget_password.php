<?php
session_start();
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Singh Event Planner</title>
    <?php include 'links.php' ?>
    <?php include 'connection.php' ?>
</head>

<body class="bg-warning">


    <div class="container-fluid bg-warning pb-5 pt-3" style="height: 100%;">
        <h1 class="text-center pt-5">Change Your Password</h1>

        <hr class="my-4" style="width: 340px;">

        <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
            <div class="row justify-content-center">
                <div class="input-group mb-3 col-md-4">
                    <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-envelope"></i></span>
                    <input type="text" class="form-control" aria-label="Sizing example input" name="email" value="" placeholder="Email Address" aria-describedby="inputGroup-sizing-default" required>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="input-group mb-3 col-md-4">
                    <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-phone"></i></span>
                    <input type="text" class="form-control" aria-label="Sizing example input" name="mobile" value="" placeholder="Mobile Number" aria-describedby="inputGroup-sizing-default" required>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="input-group mb-3 col-md-4">
                    <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-lock"></i></span>
                    <input type="text" class="form-control" aria-label="Sizing example input" name="password" value="" placeholder="New Password" aria-describedby="inputGroup-sizing-default" required>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="input-group mb-3 col-md-4">
                    <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-lock"></i></span>
                    <input type="text" class="form-control" aria-label="Sizing example input" name="cpassword" value="" placeholder="Confirm Password" aria-describedby="inputGroup-sizing-default" required>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="input-group mb-3 col-md-4 mt-2 justify-content-md-center">
                    <button type="submit" name="submit" value="" class="btn btn-primary btn-lg" style="width: 340px;">Update Password</button>
                </div>
            </div>

        </form>


        <p class="text-center">Have an account?<a href="login.php"> Log In</a></p>
    </div>


</body>

</html>