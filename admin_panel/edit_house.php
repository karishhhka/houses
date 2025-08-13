<?php include 'config.php'; 
if (!isset($_GET['id'])) {
    die("ID дома не указан.");
}
$id = $_GET['id'];
// Обновление дома
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $updated_at = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("UPDATE houses SET name = ?, address = ?, description = ?, price = ?, updated_at = ? WHERE id_houses = ?");
    $stmt->execute([$name, $address, $description, $price, $updated_at, $id]);
    header("Location: manage_houses.php");
    exit;
}
// Получение данных дома
$stmt = $pdo->prepare("SELECT * FROM houses WHERE id_houses = ?");
$stmt->execute([$id]);
$house = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$house) {
    die("Дом не найден.");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование дома</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="adminka">
            <div class="adminka-header">
                <h1 class="adminka-header-h1">Редактирование дома</h1>
                <hr class="adminka-header-hr">
                <a class="adminka-header-a" href="manage_houses.php">Назад</a>
            </div>
            <div class="adminka-info">
                <!-- Форма для редактирования дома -->
                <form method="POST">
                    <input type="text" name="name" value="<?= htmlspecialchars($house['name']) ?>" required>
                    <input type="text" name="address" value="<?= htmlspecialchars($house['address']) ?>" required>
                    <textarea name="description"><?= htmlspecialchars($house['description']) ?></textarea>
                    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($house['price']) ?>" required>
                    <button type="submit">Обновить дом</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>