<?php
// houses.php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Добавление нового дома
    if (isset($_POST['add_house'])) {
        $name = $_POST['name'];
        $address = $_POST['address'];
        $description = $_POST['description'];
        $price = $_POST['price'];

        $stmt = $pdo->prepare("INSERT INTO houses (name, address, description, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $address, $description, $price]);
    }
}

// Получение всех домов
$stmt = $pdo->query("SELECT * FROM houses");
$houses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Управление домами</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Название" required>
    <input type="text" name="address" placeholder="Адрес" required>
    <textarea name="description" placeholder="Описание"></textarea>
    <input type="number" name="price" placeholder="Цена" required>
    <button type="submit" name="add_house">Добавить дом</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Название</th>
        <th>Адрес</th>
        <th>Описание</th>
        <th>Цена</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($houses as $house): ?>
    <tr>
        <td><?= $house['id_houses'] ?></td>
        <td><?= $house['name'] ?></td>
        <td><?= $house['address'] ?></td>
        <td><?= $house['description'] ?></td>
        <td><?= $house['price'] ?></td>
        <td>
            <a href="edit_house.php?id=<?= $house['id_houses'] ?>">Редактировать</a>
            <a href="delete_house.php?id=<?= $house['id_houses'] ?>">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
