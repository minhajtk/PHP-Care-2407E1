<?php
$id = $_GET['delete'];

$sql = "DELETE FROM `hospotal` WHERE hospital_id = '$id'";
$query= mysqli_query($conn,$sql);
if($query){
    echo "
    <script>
    window.location.href='http://localhost/Eproject/admin/hospitals.php';
    </script>
    "
}


?>