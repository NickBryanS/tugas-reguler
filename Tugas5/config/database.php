<?php
$host = "localhost";
$username = "root";
$password = "basdat2024";
$database = "tugas5_crud";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>