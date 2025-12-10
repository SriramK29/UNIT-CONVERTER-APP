<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "UC";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
