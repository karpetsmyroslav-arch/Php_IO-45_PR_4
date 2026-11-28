<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

$pdo = require_once __DIR__ . '/db.php';

// Спеціальна вибірка: рослини, що потребують поливу сьогодні (needsWaterToday)
$needsWaterStmt = $pdo->query(
    "SELECT * FROM plants WHERE DATE_ADD(last_watered_at, INTERVAL watering_interval_days DAY) <= CURDATE()"
);
$plantsNeedingWater = $needsWaterStmt->fetchAll();

// Пошук за назвою (findByName) або виведення всіх записів
$searchName = trim($_GET['search_name'] ?? '');
if ($searchName !== '') {
    $stmt = $pdo->prepare("SELECT * FROM plants WHERE name = :name");
    $stmt->execute([':name' => $searchName]);
    $plants = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("SELECT * FROM plants ORDER BY id DESC");
    $plants = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Практична №4 — Каталог рослин (PDO)</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 900px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .box { background: #f9f9f9; border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-box { background: #fff3f3; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .btn { padding: 5px 10px; text-decoration: none; border: 1px solid #888; border-radius: 3px; color: #000; background: #eee; font-size: 0.9em; display: inline-block; }
        .btn-water { background: #d4edda; border-color: #c3e6cb; }
        .btn-del { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .form-inline { display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; }
        .form-group { display: flex; flex-direction: column; }
        input { padding: 6px; }
    </style>
</head>
<body>

    <h1>Каталог догляду за рослинами (PDO / MySQL)</h1>

    <!-- Вибірка needsWaterToday() -->
    <div class="alert-box">
        <h3>Потребують поливу сьогодні (<?= count($plantsNeedingWater) ?>):</h3>
        <?php if (empty($plantsNeedingWater)): ?>
            <p>Усі рослини политі вчасно!</p>
        <?php else: ?>
            <ul>
                <?php foreach ($plantsNeedingWater as $p): ?>
                    <li>
                        <strong><?= htmlspecialchars($p['name']) ?></strong> 
                        (останній полив: <?= htmlspecialchars($p['last_watered_at']) ?>, інтервал: <?= (int)$p['watering_interval_days'] ?> дн.)
                        — <a href="water.php?id=<?= (int)$p['id'] ?>">Відмітити полив сьогодні</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <!-- Форма додавання (Крок 4: INSERT) -->
    <div class="box">
        <h3>Додати нову рослину</h3>
        <form action="add.php" method="post" class="form-inline">
            <div class="form-group">
                <label for="name">Назва рослини:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="watering_interval_days">Інтервал (днів):</label>
                <input type="number" id="watering_interval_days" name="watering_interval_days" min="1" required>
            </div>
            <div class="form-group">
                <label for="last_watered_at">Останній полив:</label>
                <input type="date" id="last_watered_at" name="last_watered_at" max="<?= date('Y-m-d') ?>" required>
            </div>
            <button type="submit" style="padding: 7px 15px;">Додати</button>
        </form>
    </div>

    <!-- Пошук за назвою (findByName) -->
    <div class="box">
        <form action="index.php" method="get" class="form-inline">
            <div class="form-group">
                <label for="search_name">Точний пошук за назвою:</label>
                <input type="text" id="search_name" name="search_name" value="<?= htmlspecialchars($searchName) ?>" placeholder="Наприклад: Монстера">
            </div>
            <button type="submit" style="padding: 7px 15px;">Знайти</button>
            <?php if ($searchName !== ''): ?>
                <a href="index.php" class="btn" style="padding: 7px 10px;">Скинути фільтр</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Таблиця всіх записів (Крок 3: SELECT) -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Назва</th>
                <th>Інтервал поливу (днів)</th>
                <th>Останній полив</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($plants)): ?>
                <tr><td colspan="5">Записів не знайдено.</td></tr>
            <?php else: ?>
                <?php foreach ($plants as $plant): ?>
                    <tr>
                        <td><?= (int)$plant['id'] ?></td>
                        <td><?= htmlspecialchars($plant['name']) ?></td>
                        <td><?= (int)$plant['watering_interval_days'] ?></td>
                        <td><?= htmlspecialchars($plant['last_watered_at']) ?></td>
                        <td>
                            <a href="water.php?id=<?= (int)$plant['id'] ?>" class="btn btn-water">Полити сьогодні</a>
                            <a href="edit.php?id=<?= (int)$plant['id'] ?>" class="btn">Редагувати</a>
                            <a href="delete.php?id=<?= (int)$plant['id'] ?>" class="btn btn-del" 
                               onclick="return confirm('Ви дійсно хочете видалити цю рослину?');">Видалити</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>