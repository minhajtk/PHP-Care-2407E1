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
   
<h2>hospital insert</h2>
         
 <form action="" method="POST" enctype="multipart/form-data">

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Hospital Name</label>
    <input type="text" name="H_name" class="form-control" id="exampleInputPassword1">
  </div>
  
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
 
<?php
include('./connection.php');

if($_SERVER['REQUEST_METHOD'] == "POST"){
   
    $hospital_name = $_POST['H_name'];

    $sql = "INSERT INTO `hospotal` ( `hospital_name`) 
            VALUES ( '$hospital_name')";

    $result = mysqli_query($conn, $sql);
    if($result){
        echo "Inserted successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
 
<div class="container">
  <?php
  include('./connection.php');
  ?>
  <h2>Hospital Records</h2>

  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-danger">Record deleted successfully!</div>
  <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success">Record updated successfully!</div>
  <?php endif; ?>

  <?php if ($updateId): ?>
    <h4>Edit Hospital</h4>
    <form method="POST" class="mb-4">
      <input type="hidden" name="hospital_id" value="<?php echo $updateId; ?>">
      <div class="mb-3">
        <label class="form-label">Hospital Name</label>
        <input type="text" class="form-control" name="hospital_name" value="<?php echo $hospital_name; ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="hospital_table.php" class="btn btn-secondary">Cancel</a>
    </form>
  <?php endif; ?>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Hospital Name</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM hospotal");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>{$row['hospital_id']}</td>
              <td>{$row['hospital_name']}</td>
              <td>
                <a href='hospital_table.php?edit={$row['hospital_id']}' class='btn btn-sm btn-warning'>Edit</a>
                <a href='hospital_table.php?delete={$row['hospital_id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
              </td>
            </tr>";
    }
    ?>
    </tbody>
  </table>
</div>
<?php
include('./connection.php');

// Delete logic
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    $delQuery = "DELETE FROM hospotal WHERE hospital_id = $deleteId";
    mysqli_query($conn, $delQuery);
    header("Location: hospital_table.php?deleted=1");
    exit();
}

// Update logic
$updateId = '';
$hospital_name = '';
if (isset($_GET['edit'])) {
    $updateId = $_GET['edit'];
    $fetch = mysqli_query($conn, "SELECT * FROM hospotal WHERE hospital_id = $updateId");
    $row = mysqli_fetch_assoc($fetch);
    $hospital_name = $row['hospital_name'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['hospital_id'];
    $name = $_POST['hospital_name'];
    $updateQuery = "UPDATE hospotal SET hospital_name = '$name' WHERE hospital_id = $id";
    mysqli_query($conn, $updateQuery);
    header("Location: hospital_table.php?updated=1");
    exit();
}
?>

 <?php
     include('./footer.php');
      ?>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>