<?php include 'config.php'; 
// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM houses WHERE id_houses = ?");
    $stmt->execute([$id]);
}
// Обработка добавления
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_house'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("INSERT INTO houses (name, address, description, price, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $address, $description, $price, $created_at, $updated_at]);
}
// Получение всех домов
$stmt = $pdo->query("SELECT * FROM houses");
$houses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление домами</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="adminka">
            <div class="adminka-header">
                <h1 class="adminka-header-h1">Управление домами</h1>
                <hr class="adminka-header-hr">
                <a class="adminka-header-a" href="adminka.php">Назад</a>
            </div>
            <div class="adminka-info">
                <!-- Форма для добавления нового дома -->
                <form method="POST">
                    <input type="text" name="name" placeholder="Название" required>
                    <input type="text" name="address" placeholder="Адрес" required>
                    <textarea name="description" placeholder="Описание"></textarea>
                    <input type="number" step="0.01" name="price" placeholder="Цена" required>
                    <button type="submit" name="add_house">Добавить дом</button>
                </form>
                <!-- Таблица домов -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Адрес</th>
                            <th>Описание</th>
                            <th>Цена</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($houses as $house): ?>
                            <tr>
                                <td><?= htmlspecialchars($house['id_houses']) ?></td>
                                <td><?= htmlspecialchars($house['name']) ?></td>
                                <td><?= htmlspecialchars($house['address']) ?></td>
                                <td><?= htmlspecialchars($house['description']) ?></td>
                                <td><?= htmlspecialchars($house['price']) ?></td>
                                <td>
                                    <a href="edit_house.php?id=<?= $house['id_houses'] ?>">Редактировать</a>
                                    <a href="?delete=<?= $house['id_houses'] ?>" onclick="return confirm('Вы уверены?')">Удалить</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>