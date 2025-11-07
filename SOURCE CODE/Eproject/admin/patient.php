<?php 
include('./connection.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">


<?php include('./connection.php'); ?>

    <!-- Patient Display Table -->
    <h4 class="mt-5">Patient List</h4>
    <table class="table table-bordered table-striped mt-3">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Patient Name</th>
          <th>Disease</th>
          <th>Contact</th>
          <th>City</th>
        </tr>
      </thead>
      <tbody>
        <?php
        include('./connection.php');
        $sql = "SELECT * FROM patients";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0):
          while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
          <td><?php echo $row['patient_id']; ?></td>
          <td><?php echo $row['patient_name']; ?></td>
          <td><?php echo $row['patient_diseas']; ?></td>
          <td><?php echo $row['patient_contact']; ?></td>
          <td><?php echo $row['patient_city']; ?></td>
        </tr>
        <?php
          endwhile;
        else:
        ?>
        <tr>
          <td colspan="5" class="text-center">No patients found.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </form>
</div>
</body>
</html>


