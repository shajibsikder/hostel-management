<?php
// Developer: Md. Shajib Sikder | https://github.com/shajibsikder

$host = "YOUR-SITE-URL";
$user = "DB_USERNAME";
$password = "DATABASE_PASSWARD";
$database = "DATABASE_NAME";
$port = 3306;

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
