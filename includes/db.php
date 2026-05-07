<?php
$host = "localhost";
$user = "root";
$pass = "root123";
$dbname = "localconnect_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
