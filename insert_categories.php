<?php
include 'connection.php';
include 'link.php';
if (isset($_POST['insert_cat'])) {
  $category_title = $_POST['cat_title'];
  // // select data from database
  $select_query = "Select * from categories where cat_title='$category_title'";
  $result_select = mysqli_query($con, $select_query);
  $number = mysqli_num_rows($result_select);
  if ($number > 0) {
    echo "<script>alert('This Category is present inside the database')</script>";
  } else {
  $insert_query = "insert into categories (cat_title) values ('$category_title')";
  $result = mysqli_query($con, $insert_query);
  if ($result) {
    echo "<script>alert('Category has been inserted successfully')</script>";
  }
}
}
?>
<h1 class="text-center text-success" style="font-family: monotype corsiva;">Insert Categories</h1>
<form action="" method="post" class="mb-2">
    <div class="input-group w-90 mb-2">
        <span class="input-group-text bg-info" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
        <input type="text" class="form-control" name="cat_title" placeholder="Insert Categories" aria-label="Categories"
            aria-describedby="basic-addon1">
    </div>
    <div class="input-group w-10 mb-2 m-auto">
        <input type="submit" class="p-2 my-3 border-0 bg-info" name="insert_cat" value="Insert Categories">
    </div>
</form>