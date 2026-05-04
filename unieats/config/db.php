<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "unieats";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>