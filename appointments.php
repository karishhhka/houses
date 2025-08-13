<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Добавление новой записи
    if (isset($_POST['add_appointment'])) {
        $id_users = $_POST['id_users'];
        $id_houses = $_POST['id_houses'];
        $appointment_date = $_POST['appointment_date'];

        $stmt = $pdo->prepare("INSERT INTO appointments (id_users, id_houses, appointment_date) VALUES (?, ?, ?)");
        $stmt->execute([$id_users, $id_houses, $appointment_date]);
    }
}

// Получение всех записей
$stmt = $pdo->query("SELECT * FROM appointments");
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Управление записями</h2>

<form method="POST">
    <input type="number" name="id_users" placeholder="ID Пользователя" required>
    <input type="number" name="id_houses" placeholder="ID Дома" required>
    <input type="datetime-local" name="appointment_date" required>
    <button type="submit" name="add_appointment">Добавить запись</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>ID Пользователя</th>
        <th>ID Дома</th>
        <th>Дата записи</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($appointments as $appointment): ?>
    <tr>
        <td><?= $appointment['id_appointments'] ?></td>
        <td><?= $appointment['id_users'] ?></td>
        <td><?= $appointment['id_houses'] ?></td>
        <td><?= $appointment['appointment_date'] ?></td>
        <td>
            <a href="edit_appointment.php?id=<?= $appointment['id_appointments'] ?>">Редактировать</a>
            <a href="delete_appointment.php?id=<?= $appointment['id_appointments'] ?>">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
