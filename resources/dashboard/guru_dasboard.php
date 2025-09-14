<?php
session_start();
if ($_SESSION['role'] != 'guru') { header("Location: index.php"); exit; }
echo "<h1>Selamat datang Guru!</h1>";
echo "<p>Ini dashboard guru. Kamu bisa mengisi absensi dan memantau siswa.</p>";
