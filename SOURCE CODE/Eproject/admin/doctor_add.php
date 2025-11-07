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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  <!-- Add Doctor Form -->
<div class="container mt-5">
  <h2>Add Doctor</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Doctor Name</label>
      <input type="text" name="doctor_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Specialist</label>
      <input type="text" name="specialist" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Contact</label>
      <input type="text" name="contact" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Image</label>
      <input type="file" name="image" class="form-control" required>
    </div>

    <div class="mb-3">
  <label class="form-label">City</label>
  <select name="city" class="form-control" required>
    <option value="">Select City</option>
    <?php
    // Verify connection
    if (!$conn) {
        echo "<option value=''>Database Error</option>";
    } else {
        $query = "SELECT city_id, city_name FROM city";
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            echo "<option value=''>Query Error: " . htmlspecialchars(mysqli_error($conn)) . "</option>";
        } elseif (mysqli_num_rows($result) === 0) {
            echo "<option value=''>No cities available</option>";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='".htmlspecialchars($row['city_id'])."'>"
                    .htmlspecialchars($row['city_name'])."</option>";
            }
        }
    }
    ?>
  </select>   
</div>

    <div class="mb-3">
  <label class="form-label">hospital</label>
  <select name="hospital" class="form-control" required>
    <option value="">Select hospital</option>
    <?php
    // Verify connection
    if (!$conn) {
        echo "<option value=''>Database Error</option>";
    } else {
        $query = "SELECT hospital_id, hospital_name FROM hospotal";
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            echo "<option value=''>Query Error: " . htmlspecialchars(mysqli_error($conn)) . "</option>";
        } elseif (mysqli_num_rows($result) === 0) {
            echo "<option value=''>No cities available</option>";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='".htmlspecialchars($row['hospital_id'])."'>"
                    .htmlspecialchars($row['hospital_name'])."</option>";
            }
        }
    }
    ?>
  </select>   
</div>

    <button type="submit" name="submit" class="btn btn-success">Add Doctor</button>
  </form>
</div>
<?php
include('./connection.php');
if (isset($_POST['submit'])) {
  $doctor_name = $_POST['doctor_name'];
  $specialist = $_POST['specialist'];
  $email = $_POST['email'];
  $contact = $_POST['contact'];
  $city_id = $_POST['city'];
  $hospital_id = $_POST['hospital'];

  // Image Upload
  $image = $_FILES['image']['name'];
  $tmp_name = $_FILES['image']['tmp_name'];
  $upload_path = "./images" . basename($image);
  move_uploaded_file($tmp_name, $upload_path);

  // Insert Query
  $sql = "INSERT INTO `doctors`( `city_id`, `Doctor_name`, `image`, `specailist`, `email`, `contact`, `hospital_id`) 
  VALUES ('$city_id','$doctor_name','$upload_path','$specialist','$email','$contact','$hospital_id')";

  $stmt = mysqli_query($conn, $sql);
  mysqli_stmt_bind_param($stmt, "isssss", $city_id, $doctor_name, $image, $specialist, $email, $contact ,$hospital_id);

  if (mysqli_stmt_execute($stmt)) {
      echo "<div class='alert alert-success'>Doctor added successfully!</div>";
  } else {
      echo "<div class='alert alert-danger'>Failed to add doctor: " . mysqli_error($conn) . "</div>";
  }
}

?>

  <table class="table table-bordered">
  <thead>
    <tr>
      <th>#</th>
      <th>Image</th>
      <th>Name</th>
      <th>Specialist</th>
      <th>Email</th>
      <th>Contact</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $res = mysqli_query($conn, "SELECT * FROM doctors");
    $i = 1;
    while ($row = mysqli_fetch_assoc($res)) {
      echo "<tr>
        <td>{$i}</td>
        <td><img src='{$row['image']}' width='50'></td>
        <td>{$row['Doctor_name']}</td>
        <td>{$row['specialist']}</td>
        <td>{$row['email']}</td>
        <td>{$row['contact']}</td>
        <td>
          <a href='doctor.php?edit={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
          <a href='doctor.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure to delete?')\">Delete</a>
        </td>
      </tr>";
      $i++;
    }
    ?>
  </tbody>
</table>
  </body>
</html>
