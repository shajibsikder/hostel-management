<?php
// Developer: Md. Shajib Sikder | https://github.com/shajibsikder

$host = "sql105.infinityfree.com";
$user = "if0_43749468";
$password = "E6He4onb6cfok1";
$database = "if0_43749468_Hostel";
$port = 3306;

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
