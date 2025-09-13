<?php
$host = "localhost";
$user = "root";   // default in XAMPP
$pass = "";       // leave blank if you didn’t set a MySQL password
$dbname = "admission_system";  // must match your DB name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
