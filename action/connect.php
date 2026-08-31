<?php
$host = "localhost";
$user = "root";
$pass = "";

// เชื่อมต่อ DB โดราเอมอน
$conn_doraemon = mysqli_connect($host, $user, $pass, "doraemon_db");
// เชื่อมต่อ DB ล็อกอิน
$conn_login = mysqli_connect($host, $user, $pass, "login");

if (!$conn_doraemon || !$conn_login) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}

mysqli_set_charset($conn_doraemon, "utf8mb4");
mysqli_set_charset($conn_login, "utf8mb4");
?>