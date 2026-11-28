<?php
declare(strict_types=1);

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $pdo = require_once __DIR__ . '/db.php';
    $stmt = $pdo->prepare('UPDATE plants SET last_watered_at = CURDATE() WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: index.php');
exit;