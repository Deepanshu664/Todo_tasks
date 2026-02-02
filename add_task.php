<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task = trim($_POST['task'] ?? '');

    if ($task !== '') {
        $pdo = getPDO();
        $stmt = $pdo->prepare('INSERT INTO tasks (task) VALUES (:task)');
        $stmt->execute(['task' => $task]);
    }
}

// INSERT ke baad wapas index.php par bhejo
header('Location: index.php');
exit;
