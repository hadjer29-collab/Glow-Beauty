<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "glow_beauty";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Glow Beauty Database Connected Successfully!";
?>