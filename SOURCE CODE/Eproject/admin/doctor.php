  <?php 
include('./connection.php');

?>
  <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
   
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    
  
 <?php
include('./connection.php');
 ?>
<?php
include('./sidebar.php');
 ?>


<div class="container my-5">
  <h2 class="mb-4 text-center">Doctor List</h2>

  <?php if (!empty($message)) echo $message; ?>

  <table class="table table-bordered table-striped table-hover">
    <thead class="table-dark text-center">
      <tr>
        <th>ID</th>
        <th>Doctor Name</th>
        <th>Image</th>
        <th>Specialist</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody class="text-center">
      <?php
      



// Delete logic
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $sql = "DELETE FROM doctors WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success text-center'>Doctor deleted successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>Error deleting doctor.</div>";
    }
}

      $sql = "SELECT * FROM doctors";
      $result = mysqli_query($conn, $sql);

      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['Doctor_name']}</td>
                  <td><img src='../{$row['image']}' width='80' height='80' class='rounded-circle'></td>
                  <td>{$row['specialist']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['contact']}</td>
                  <td>
                    <a href='?delete_id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure to delete this doctor?');\">
                      Delete
                    </a>
                  </td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='7' class='text-center'>No doctors found.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>