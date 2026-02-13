<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singh Event Planner</title>

    <?php
    include 'link.php';
    include 'connection.php';
    ?>
</head>

<body>
    <div class="container">
        
        <?php
        $sql = "SELECT * FROM insert_image";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                echo '<h1 class="text-center text-success mt-3" style="font-family: monotype corsiva;">All Inserted Images Are Here</h1>';
                echo '<table class="table table-striped">';
                echo '<thead>';
                echo '<tr>';
                echo '<th scope="col">id</th>';
                echo '<th scope="col">Category</th>';
                echo '<th scope="col">Image</th>';
                echo '<div><th scope="col">Update</th><th scope="col">Delete</th></div>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    echo '<th>' . $row['id'] . '</th>';
                    echo '<td>' . $row['image_cat'] . '</td>';
                    ?>
                    <td><img class="img-fluid" style="height: 100px; width:100px; object-fit:cover;" src="image/<?php echo $row['image']; ?>" alt="Card image cap"></td>
                    <?php
                    

                    ?>
                    <td><a href="update_inserted_images.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="bottom" title="Update"><i class="fa fa-edit text-success"></i></a></td>
                    <td><a href="delete_inserted_images.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash text-danger"></i></a></td>
                    <?php
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
                // Free result set
                mysqli_free_result($result);
            } else { 
                ?>
                <h1 class='text-center text-danger' style='font-family: monotype corsiva'>
                <?php echo "No image found <br> Please Insert Images"; ?>
                </h1>
                <?php
            }
        } else {
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }
        
        // Close connection
        mysqli_close($con);
        ?>
        
    </div>

</body>

</html>