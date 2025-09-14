<?php 
session_start();
if ($_SESSION['role'] != "siswa") { header("Location: index.php"); exit; }
echo "<h1>Halo " . $_SESSION['user']['nama'] . "!</h1>";
echo "<p>Ini halaman dashboard siswa. Kamu bisa melihat absensi pribadimu di sini.</p>";
?>