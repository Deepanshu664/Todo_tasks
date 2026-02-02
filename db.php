<?php
// Database connection using PDO. Configure these values to match your environment.
$host = '127.0.0.1';
$db   = 'todo_db';
$user = 'root';
$pass = ''; // set your MySQL root password if any
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // In production, avoid echoing errors. For development we show it.
    exit('Database connection failed: ' . $e->getMessage());
}

// Ensure the tasks table exists
$create = "CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$pdo->exec($create);

function getPDO()
{
    global $pdo;
    return $pdo;
}
