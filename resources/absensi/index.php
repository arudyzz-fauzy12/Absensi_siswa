<?php
include "../../connection-db/config.php";
$result = mysqli_query(
    $conn,
    "SELECT absensi.id_absensi, siswa.nis, siswa.nama, siswa.kelas, siswa.jurusan, absensi.tanggal, absensi.status 
   FROM absensi 
   JOIN siswa ON absensi.id_siswa = siswa.id_siswa 
   ORDER BY absensi.tanggal DESC"
);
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
    <h2>Data Absensi</h2>
    <a href="../../resources/absensi/absensi_tambah.php"> Tambah Absensi</a>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="card" style="width: 18rem;">
            <img src="..." class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">ID Absensi #<?= $row['id_absensi'] ?></h5>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">NIS : <?= $row['nis'] ?></li>
                <li class="list-group-item">Nama Siswa : <?= $row['nama'] ?></li>
                <li class="list-group-item">Kelas : <?= $row['kelas'] ?></li>
                <li class="list-group-item">Jurusan : <?= $row['jurusan'] ?></li>
            </ul>
            <div class="card-body">
                <p class="card-link bg-secondary text-black"><?= $row['tanggal'] ?></p>
                <p class="card-link bg-secondary text-black"><?= $row['status'] ?></p>
            </div>
            <div class="card-footer">
                <a class="bg-primary text-white" href="absensi_edit.php?id=<?= $row['id_absensi'] ?>">Edit data</a>
                <a class="bg-primary text-white" href="delete.php?id=<?= $row['id_absensi'] ?>">Hapus</a>
            </div>
        </div>
        <?php } ?>
</body>

</html>