
<?php

$host = "127.0.0.1";
$user = "root";
$password = "root";
$database = "espaceMember";
$port = 3309;

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database connected successfully!";
