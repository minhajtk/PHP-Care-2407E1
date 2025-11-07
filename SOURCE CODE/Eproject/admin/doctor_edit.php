<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
<h2 class="mt-5">Doctor List</h2>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>