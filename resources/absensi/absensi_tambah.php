<?php
include "../../connection-db/config.php";
$result = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <form action="create.php" method="POST">
        <div class="mb-3">
            <label for="id_siswa" class="form-label">ID Siswa</label>
            <select name="id_siswa" class="form-select">
                <option value="" disabled selected>Masukkan ID Kamu</option>
                <?php while ($s = mysqli_fetch_assoc($result)) { ?>
                    <option value="<?= $s['id_siswa'] ?>"><?= $s['nis'] ?> - <?= $s['nama'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" id="tanggal">
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="" disabled selected>-- Pilih Status --</option>
                <option value="Hadir">Hadir</option>
                <option value="Sakit">Sakit</option>
                <option value="Izin">Izin</option>
                <option value="Alfa">Alfa</option>
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" name="simpan">Tambah</button>
        </div>
    </form>
</body>

</html>