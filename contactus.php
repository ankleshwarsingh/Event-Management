<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Singh Event Planner</title>
    <?php
    include 'link.php';
    ?>
</head>

<body>
    <!-- Header Start -->
    <?php
    include 'navbar.php';
    ?>
    <!-- Header Ends -->
    <!-- Contact Starts-->
<section class="container-fluid row justify-content-evenly pb-5 pt-2" style="background-color: whitesmoke;">
    <div class="col-md-5 mt-5">
        <h3 class="mb-4">Contact Form</h3>
        <form>
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" required name="name" id="name" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" class="form-control" required name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
            </div>
            <div class="mb-3">
                <label for="number" class="form-label">Mobile Number</label>
                <input type="number" class="form-control" required name="number" id="exampleInputnumber1" aria-describedby="numberHelp">
                <div id="numberHelp" class="form-text">We'll never share your number with anyone else.</div>
            </div>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Query</label>
                <textarea class="form-control" placeholder="Write Your Query Here..." name="query" id="exampleFormControlTextarea1" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-danger">Submit</button>
        </form>
    </div>
    <div class="col-md-5 mt-5 justify-content-evenly">
        <h3 class="mb-4">Address</h3>
        <p>Dumraila, Khajni, Gorakhpur, Uttar Pradesh <br> INDIA - 273212 <br><i class="bi bi-telephone-outbound"></i> : +91 6387092485</p>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3565.151145929225!2d83.175309514965!3d26.675648083230325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39913fa73d080c91%3A0x9ed7d52428487b83!2sSingh%20Event%20Planner!5e0!3m2!1sen!2sin!4v1669448953715!5m2!1sen!2sin" style="width: 100%;" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>
<!-- Contact Ends -->
    

    <!-- Footer Start -->
    <?php
    include 'footer.php';
    ?>
    <!-- Footer Ends -->
    <!-- End of .container -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
</body>

</html>