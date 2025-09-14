<?php
session_start();
if ($_SESSION['role'] != 'admin') { header("Location: index.php"); exit; }
echo "<h1>Selamat datang Admin!</h1>";
echo "<p>Ini dashboard admin. Kamu bisa kelola data siswa, guru, dan absensi.</p>";
