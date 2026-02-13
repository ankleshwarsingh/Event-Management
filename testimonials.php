<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    include 'link.php';
    include 'connection.php';
    ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>

<body>
    <!-- Header Start -->
    <?php
    include 'navbar.php';
    ?>
    <!-- Header Ends -->
    <section class="container justify-content-center pb-2">
    <?php
            $sql = "select * from testomonial order by rand() limit 0,10";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
        <div class="row mt-2 mb-2">
            
                <div class="col-md-7 text-center" style="margin-top:10%;">
                    <h4 class="text-danger"><?php echo $row['groom_name'] . '+' . $row['bride_name']; ?></h4>
                    <p class="text-primary"><?php echo $row['detail']; ?></p>
                </div>
                <div class="col-md-5">
                    <img style="width: 100%; height: 100%;" class="img-responsive" src="image/<?php echo $row['image']; ?>" alt="error_404">
                </div>
            
        </div>
        <?php
            }
            ?>

    </section>
    <!-- Footer Start -->
    <?php
    include 'footer.php';
    ?>
    <!-- Footer Ends -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>

</html>