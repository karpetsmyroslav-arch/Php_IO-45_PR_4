<?php
declare(strict_types=1);

$pdo = require_once __DIR__ . '/db.php';

// Обробка збереження змін (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $interval = (int)($_POST['watering_interval_days'] ?? 0);
    $lastWatered = $_POST['last_watered_at'] ?? '';

    if ($id > 0 && $name !== '' && $interval > 0 && $lastWatered !== '') {
        $stmt = $pdo->prepare(
            'UPDATE plants 
             SET name = :name, watering_interval_days = :interval, last_watered_at = :last_watered 
             WHERE id = :id'
        );
        $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':interval' => $interval,
            ':last_watered' => $lastWatered,
        ]);
    }

    header('Location: index.php');
    exit;
}

// Завантаження даних для форми (GET)
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM plants WHERE id = :id');
$stmt->execute([':id' => $id]);
$plant = $stmt->fetch();

if (!$plant) {
    die('Рослину не знайдено.');
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування рослини</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 500px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
    </style>
</head>
<body>
    <h1>Редагувати запис #<?= (int)$plant['id'] ?></h1>
    <form action="edit.php" method="post">
        <input type="hidden" name="id" value="<?= (int)$plant['id'] ?>">

        <div class="form-group">
            <label for="name">Назва рослини:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($plant['name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="watering_interval_days">Інтервал поливу (днів):</label>
            <input type="number" id="watering_interval_days" name="watering_interval_days" 
                   value="<?= (int)$plant['watering_interval_days'] ?>" min="1" required>
        </div>

        <div class="form-group">
            <label for="last_watered_at">Останній полив:</label>
            <input type="date" id="last_watered_at" name="last_watered_at" 
                   value="<?= htmlspecialchars($plant['last_watered_at']) ?>" max="<?= date('Y-m-d') ?>" required>
        </div>

        <button type="submit" style="padding: 8px 15px;">Зберегти зміни</button>
        <a href="index.php" style="margin-left: 10px;">Скасувати</a>
    </form>
</body>
</html>