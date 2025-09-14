<?php
include "../../connection-db/config.php";

if (isset($_POST['update'])) {
    $id = $_POST['id_absensi'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    $sql = "UPDATE absensi SET tanggal='$tanggal', status='$status' WHERE id_absensi=$id";
    mysqli_query($conn, $sql);

    header("Location: index.php");
}
