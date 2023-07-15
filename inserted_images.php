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
        <h1 class="text-center text-success mt-3" style="font-family: monotype corsiva;">All Inserted Images Are Here</h1>
        <?php
        $sql = "SELECT * FROM insert_image";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                echo '<table class="table table-striped">';
                echo '<thead>';
                echo '<tr>';
                echo '<th scope="col">id</th>';
                echo '<th scope="col">Category</th>';
                echo '<th scope="col">Image</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    echo '<th>' . $row['id'] . '</th>';
                    echo '<td>' . $row['image_cat'] . '</td>';
                    echo "<td>" . "<img src=image/". $row['image'] . ' width=100px height="100px">' . "</td>";
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
                // Free result set
                mysqli_free_result($result);
            } else {
                echo "No records found";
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