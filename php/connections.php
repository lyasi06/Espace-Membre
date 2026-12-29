<?php
$config = require_once __DIR__ . '/config.local.php';

try {
    $conn = new mysqli(
        $config['host'],
        $config['user'],
        $config['password'],
        $config['database'],
        $config['port']
    );

    $conn->set_charset("utf8mb4");

    #echo "Database connected successfully!";

} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}