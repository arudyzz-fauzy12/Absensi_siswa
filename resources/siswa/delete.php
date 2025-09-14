<?php
include '../../connection-db/config.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM siswa WHERE id_siswa='$id'");
header("Location: index.php");
?>