<?php include 'config.php'; 
// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id_appointments = ?");
    $stmt->execute([$id]);
}
// Обработка добавления
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_appointment'])) {
    $id_users = $_POST['id_users'];
    $id_houses = $_POST['id_houses'];
    $appointment_date = $_POST['appointment_date'];
    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("INSERT INTO appointments (id_users, id_houses, appointment_date, created_at, updated_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$id_users, $id_houses, $appointment_date, $created_at, $updated_at]);
}
// Получение всех записей на встречи
$stmt = $pdo->query("SELECT a.*, u.name AS user_name, h.name AS house_name FROM appointments a JOIN users u ON a.id_users = u.id_users JOIN houses h ON a.id_houses = h.id_houses");
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление записями на встречи</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="adminka">
            <div class="adminka-header">
                <h1 class="adminka-header-h1">Управление записями на встречи</h1>
                <hr class="adminka-header-hr">
                <a class="adminka-header-a" href="adminka.php">Назад</a>
            </div>
            <div class="adminka-info">
                <!-- Форма для добавления новой записи -->
                <form method="POST">
                    <input type="number" name="id_users" placeholder="ID пользователя" required>
                    <input type="number" name="id_houses" placeholder="ID дома" required>
                    <input type="datetime-local" name="appointment_date" required>
                    <button type="submit" name="add_appointment">Добавить запись</button>
                </form>
                <!-- Таблица записей -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Дом</th>
                            <th>Дата встречи</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td><?= htmlspecialchars($appointment['id_appointments']) ?></td>
                                <td><?= htmlspecialchars($appointment['user_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['house_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['appointment_date']) ?></td>
                                <td>
                                    <a href="?delete=<?= $appointment['id_appointments'] ?>" onclick="return confirm('Вы уверены?')">Удалить</a>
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