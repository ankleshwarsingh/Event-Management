<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Singh Event Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>
    <section class="pb-5 pt-5" style="background-image: url(image/g2.jpg); background-size:cover;">
        <div class="container col-md-3 col-10 justify-content-center">
            <form class="row g-3 pb-3 pt-3 mt-5" style="background-color:orangered;" action="" method="POST">
                <h1 class="text-center text-primary">REGISTER HERE</h1>
                <div class="col-12">
                    <label for="inputName" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" id="inputName" placeholder="Your Name" required>
                </div>

                <div class="col-md-6">
                    <label for="inputEmail4" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="inputEmail4" placeholder="eventplanner@gmail.com" required>
                </div>
                <div class="col-md-6">
                    <label for="inputNumber" class="form-label">Phone Number</label>
                    <input type="number" name="number" class="form-control" id="inputNumber" placeholder="6387092485" required>
                </div>
                <div class="col-12">
                    <label for="inputAddress" class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" id="inputAddress" placeholder="Ghaziabad, Utar Pradesh, 201002" required>
                </div>
                <div class="col-md-6">
                    <label for="inputCity" class="form-label">City</label>
                    <input type="text" name="city" class="form-control" id="inputCity" placeholder="Ghaziabad" required>
                </div>
                <div class="col-md-6">
                    <label for="inputZip" class="form-label">Pin Code</label>
                    <input type="text" name="zip" class="form-control" id="inputZip" placeholder="201002" required>
                </div>
                <div class="col-12 text-center">
                    <button type="submit" name="signin" class="btn btn-warning rounded-pill ">REGISTER</button>
                </div>
            </form>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>

<?php
include 'connection.php';
if (isset($_POST['signin'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];
    $insertquery = " insert into client_detail(name, email, number, address, city, zip) values('$name','$email','$number','$address','$city','$zip')";
    echo"$insertquery";
    mysqli_query($con, $insertquery); 
    header('location:index.php');
}
?>