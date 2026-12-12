
<?php

// CORS Configuration
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

// Database details
$host = "localhost";
$dbname = "govicare";
$username = "root";
$password = "";

try {

    // Connect to MySQL server
    $server = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $username,
        $password
    );

    $server->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Create database if not exists
    $server->exec(
        "CREATE DATABASE IF NOT EXISTS govicare
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci"
    );

    // Connect to govicare database
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Create scans table if not exists
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS scans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            disease_name VARCHAR(100),
            confidence INT,
            crop VARCHAR(100),
            description TEXT,
            treatment TEXT,
            prevention TEXT,
            image_path VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "error" => "Database connection failed"
    ]);

    exit;
}

?>
