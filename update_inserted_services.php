<?php
include 'connection.php';
include 'link.php';
if (isset($_POST['update_service'])) {
  $service_title = $_POST['service_title'];
  // select data from database
  $select_query = "Select * from services where service_title='$service_title'";
  $result_select = mysqli_query($con, $select_query);
  $number = mysqli_num_rows($result_select);
  if ($number > 0) {
    echo "<script>alert('This service is present inside the database')</script>";
  } else {
    $insert_query = "insert into services (service_title) values ('$service_title')";
    $result = mysqli_query($con, $insert_query);
    if ($result) {
      echo "<script>alert('Service has been updated successfully')</script>";
    }
  }
}
?>
<h1 class="text-center text-success" style="font-family: monotype corsiva;">Insert Service Name To Update</h1>
<form action="" method="POST" class="mb-2">
  <div class="input-group w-90 mb-2">
    <span class="input-group-text bg-info" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
    <input type="text" class="form-control" name="service_title" placeholder="Insert New Service Name" aria-label="service" aria-describedby="basic-addon1">
  </div>
  <div class="input-group w-10 mb-2 m-auto">
    <input type="submit" class="bg-info border-0 p-2 my-3" name="update_service" value="Update Service">
  </div>
</form>