<?php
session_start();
include "../connection-db/config.php";

$role = $_POST['role'];
$password = md5($_POST['password']);

if ($role === "siswa") {
    $nis = $_POST['nis'];
    $sql = "SELECT * FROM siswa WHERE nis='$nis' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($result);
        $_SESSION['role'] = "siswa";
        header("Location: siswa_dashboard.php");
    } else {
        echo "Login gagal!";
    }
}

if ($role === "admin" || $role === "guru") {
    $username = $_POST['username'];
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($result);
        $_SESSION['role'] = $role;
        if ($role === "admin") {
            header("Location: admin_dashboard.php");
        } else {
            die("Login sebagai admin gagal" . mysqli_connect_error());
        }
        if ($role === "guru") {
            header("Location: guru_dashboard.php");
        } else {
            die("Login sebagai guru gagal" . mysqli_connect_error());
        }
    } else {
        die("Proses Login gagal" . mysqli_connect_error());
    }
}
