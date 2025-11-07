<?php 
include('./connection.php');

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>

<div class="container">
  <h2>Hospital Records</h2>

  <?php

  $id = $_GET['edit'];
  $edit_sql = "SELECT * FROM `hospotal` where hospital_id = '$id'";
  $edit_query = mysqli_query($conn,$edit_sql);
  $data = mysqli_fetch_assoc($edit_query); 
  ?>

    <h4>Edit Hospital</h4>
    <form method="POST" class="mb-4">
      <input type="hidden" name="hospital_id" value="<?php echo $updateId; ?>">
      <div class="mb-3">
        <label class="form-label">Hospital Name</label>
        <input type="text" class="form-control" name="hospital_name" value="<?php echo "{$data['hospital_name']}"; ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="hospital_table.php" class="btn btn-secondary">Cancel</a>
    </form>

  
</div>
<?php
include('./connection.php');



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['hospital_name'];
    $updateQuery = "UPDATE hospotal SET hospital_name = '$name' WHERE hospital_id = $id";
    mysqli_query($conn, $updateQuery);
    header("Location: hospitals.php");
    exit();
}
?>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>