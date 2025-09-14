<?php
include "../../connection-db/config.php";
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM siswa WHERE id_siswa=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $row['id_siswa'] ?>">
    NIS: <input type="text" name="nis" value="<?= $row['nis'] ?>"><br>
    Nama: <input type="text" name="nama" value="<?= $row['nama'] ?>"><br>
    Kelas: <input type="text" name="kelas" value="<?= $row['kelas'] ?>"><br>
    Jurusan: <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>"><br>
    <button type="submit" name="update">Update</button>
  </form>
</body>

</html>
