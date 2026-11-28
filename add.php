<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = require_once __DIR__ . '/db.php';

    $name = trim($_POST['name'] ?? '');
    $interval = (int)($_POST['watering_interval_days'] ?? 0);
    $lastWatered = $_POST['last_watered_at'] ?? '';

    if ($name !== '' && $interval > 0 && $lastWatered !== '') {
        $stmt = $pdo->prepare(
            'INSERT INTO plants (name, watering_interval_days, last_watered_at) 
             VALUES (:name, :interval, :last_watered)'
        );
        $stmt->execute([
            ':name' => $name,
            ':interval' => $interval,
            ':last_watered' => $lastWatered,
        ]);
    }
}

header('Location: index.php');
exit;