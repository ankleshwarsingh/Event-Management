<?php include'connection.php';
$id = $_GET['id'];
$deletequery="delete from services where service_id='$id'";
$query = mysqli_query($con,$deletequery);
if($query){
    ?>
    <script>
    alert("Deleted Successfully");
    </script>
    <?php
}else{
    ?>
    <script>
    alert("Not Deleted");
    </script>
    <?php
}
header('location:admin_dashboard.php?inserted_services');
?>