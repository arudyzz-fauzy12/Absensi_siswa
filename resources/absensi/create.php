<?php
include "../../connection-db/config.php";

if (isset($_POST['simpan'])) {
    $id_siswa = $_POST['id_siswa'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    $sql = "INSERT INTO absensi (id_siswa, tanggal, status) VALUES ('$id_siswa', '$tanggal', '$status')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>