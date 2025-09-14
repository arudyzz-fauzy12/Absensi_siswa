<?php
include "../../connection-db/config.php";
$result = mysqli_query($conn, "SELECT * FROM siswa");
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
  <h2>Data Siswa</h2>
  <a href="../../resources/siswa/siswa_tambah.php">+ Tambah Siswa</a>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>NIS</th>
      <th>Nama</th>
      <th>Kelas</th>
      <th>Jurusan</th>
      <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= $row['id_siswa'] ?></td>
        <td><?= $row['nis'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['kelas'] ?></td>
        <td><?= $row['jurusan'] ?></td>
        <td>
          <a href="siswa_edit.php?id=<?= $row['id_siswa'] ?>">Edit</a> |
          <a href="delete.php?id=<?= $row['id_siswa'] ?>" onclick="return confirm('Yakin?')">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</body>

</html>

<?php
mysqli_close($conn);
?>