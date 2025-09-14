<?php
include "../../connection-db/config.php";
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT absensi.*, siswa.nis, siswa.nama FROM absensi JOIN siswa
   ON absensi.id_siswa = siswa.id_siswa WHERE id_absensi=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <h2>Edit Absensi</h2>
    <form method="POST" action="absensi_update.php">
        <input type="hidden" name="id_absensi" value="<?= $row['id_absensi'] ?>">
        <p>Siswa: <?= $row['nis'] ?> - <?= $row['nama'] ?></p>
        <p>Tanggal: <input type="date" name="tanggal" value="<?= $row['tanggal'] ?>"></p>
        <p>Status:
            <select name="status">
                <option <?= $row['status'] == 'Hadir' ? 'selected' : '' ?>>Hadir</option>
                <option <?= $row['status'] == 'Izin' ? 'selected' : '' ?>>Izin</option>
                <option <?= $row['status'] == 'Sakit' ? 'selected' : '' ?>>Sakit</option>
                <option <?= $row['status'] == 'Alpha' ? 'selected' : '' ?>>Alpha</option>
            </select>
        </p>
        <button type="submit" name="update">Update</button>
    </form>
</body>

</html>