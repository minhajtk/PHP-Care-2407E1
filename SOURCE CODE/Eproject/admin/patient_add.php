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
   
<?php include('./connection.php'); ?>

<h2>Add Patient</h2>
<form action="" method="POST">
    <input type="hidden" name="update_id" value="<?php echo isset($editData['id']) ? $editData['id'] : ''; ?>">
    
    <label>Patient Name:</label>
    <input type="text" name="patient_name" required value="<?php echo isset($editData['patient_name']) ? $editData['patient_name'] : ''; ?>"><br><br>

    <label>Disease:</label>
    <input type="text" name="patient_diseas" required value="<?php echo isset($editData['patient_diseas']) ? $editData['patient_diseas'] : ''; ?>"><br><br>

    <label>Contact Number:</label>
    <input type="text" name="patient_contact" required value="<?php echo isset($editData['patient_contact']) ? $editData['patient_contact'] : ''; ?>"><br><br>

    <label>City:</label>
    <input type="text" name="patient_city" required value="<?php echo isset($editData['patient_city']) ? $editData['patient_city'] : ''; ?>"><br><br>

    <input type="submit" name="<?php echo isset($editData) ? 'update' : 'add'; ?>" value="<?php echo isset($editData) ? 'Update Patient' : 'Add Patient'; ?>">
</form>

<hr>

<?php
 include('./connection.php');
// INSERT or UPDATE Logic
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id=$_POST['update_id'];
    $name = $_POST['patient_name'];
    $diseas = $_POST['patient_diseas'];
    $contact = $_POST['patient_contact'];
    $city = $_POST['patient_city'];

    if (isset($_POST['add'])) {
        $sql = "INSERT INTO `patients`(`patient_id`, `patient_name`, `patient_diseas`, `patient_contact`, `patient_city`)
         VALUES ('$id','$name','$diseas','$contact','$city')";
        $result = mysqli_query($conn, $sql);
        echo $result ? "Patient added successfully.<br>" : "Error: " . mysqli_error($conn);
    }

    if (isset($_POST['update'])) {
        $id = $_POST['update_id'];
        $sql = " UPDATE `patients` SET 
        `patient_id`='$id',
        `patient_name`=' $name',
        `patient_diseas`=' $diseas ',
        `patient_contact`='$contact',
        `patient_city`=' $city' 
                WHERE id=$id";
        $result = mysqli_query($conn, $sql);
        echo $result ? "Patient updated successfully.<br>" : "Update Error: " . mysqli_error($conn);
    }
}
?>

<?php
// DELETE Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM patients WHERE id=$id");
    echo "Patient deleted successfully.<br>";
}

// FETCH FOR EDIT
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $editQuery = mysqli_query($conn, "SELECT * FROM patients WHERE id=$id");
    $editData = mysqli_fetch_assoc($editQuery);
}
?>

<h2>Patient List</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Patient Name</th>
        <th>Disease</th>
        <th>Contact</th>
        <th>City</th>
        <th>Action</th>
    </tr>

    <?php
     include('./connection.php');
    $result = mysqli_query($conn, "SELECT * FROM patients");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['patient_id']}</td>
            <td>{$row['patient_name']}</td>
            <td>{$row['patient_diseas']}</td>
            <td>{$row['patient_contact']}</td>
            <td>{$row['patient_city']}</td>
            <td>
                <a href='?edit={$row['patient_id']}'>Edit</a> | 
                <a href='?delete={$row['patient_id']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
            </td>
        </tr>";
    }
    ?>
</table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>