<?php
include "../../connection-db/config.php";
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM absensi WHERE id_absensi='$id'");
header("Location: index.php");
?>