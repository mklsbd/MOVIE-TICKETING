<?php
$host = "localhost";
$user = "root"; // default user in XAMPP
$pass = "";     // leave blank (no password by default)
$dbname = "dbmovies";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
