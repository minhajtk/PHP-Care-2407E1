<?php
include('./connection.php');

include('./navbar.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['p_name'];
    $email = $_POST['p_email'];
    $contact = $_POST['p_contact'];
    $city = $_POST['city'];
    $hospital = $_POST['hospital'];

    $query = "INSERT INTO `form`( `name`, `email`, `contact`, `doctor`, `hospital`) 
    VALUES ('$name','$email',' $contact','$city','$hospital')";

    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<div class='alert alert-success'>Patient inserted successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Insert Patient</title>
    
    <!-- <link rel="manifest" href="site.webmanifest"> -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.png">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/gijgo.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/slicknav.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- <link rel="stylesheet" href="css/responsive.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
<div class="container mt-4">
  <h2>Add Patient</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Patient Name</label>
      <input type="text" name="p_name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="p_email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Contact</label>
      <input type="number" name="p_contact" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">City</label>
      <select name="city" class="form-control" required>
        <option value="">Select City</option>
        <?php
        $city_query = "SELECT city_id, city_name FROM city";
        $city_result = mysqli_query($conn, $city_query);
        while ($row = mysqli_fetch_assoc($city_result)) {
            echo "<option value='".htmlspecialchars($row['city_id'])."'>"
                .htmlspecialchars($row['city_name'])."</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Hospital</label>
      <select name="hospital" class="form-control" required>
        <option value="">Select Hospital</option>
        <?php
        $hospital_query = "SELECT hospital_id, hospital_name FROM hospotal"; // fix: if typo in table name, correct it
        $hospital_result = mysqli_query($conn, $hospital_query);
        while ($row = mysqli_fetch_assoc($hospital_result)) {
            echo "<option value='".htmlspecialchars($row['hospital_id'])."'>"
                .htmlspecialchars($row['hospital_name'])."</option>";
        }
        ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
<?php
include('./footer.php');
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
