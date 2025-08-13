<?php include 'config.php'; 
if (!isset($_GET['id'])) {
    die("ID записи не указан.");
}
$id = $_GET['id'];
// Обновление записи
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_users = $_POST['id_users'];
    $id_houses = $_POST['id_houses'];
    $appointment_date = $_POST['appointment_date'];
    $updated_at = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("UPDATE appointments SET id_users = ?, id_houses = ?, appointment_date = ?, updated_at = ? WHERE id_appointments = ?");
    $stmt->execute([$id_users, $id_houses, $appointment_date, $updated_at, $id]);
    header("Location: manage_appointments.php");
    exit;
}
// Получение данных записи
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE id_appointments = ?");
$stmt->execute([$id]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$appointment) {
    die("Запись не найдена.");
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование записи</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="adminka">
            <div class="adminka-header">
                <h1 class="adminka-header-h1">Редактирование записи</h1>
                <hr class="adminka-header-hr">
                <a class="adminka-header-a" href="manage_appointments.php">Назад</a>
            </div>
            <div class="adminka-info">
                <!-- Форма для редактирования записи -->
                <form method="POST">
                    <input type="number" name="id_users" value="<?= htmlspecialchars($appointment['id_users']) ?>" required>
                    <input type="number" name="id_houses" value="<?= htmlspecialchars($appointment['id_houses']) ?>" required>
                    <input type="datetime-local" name="appointment_date" value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($appointment['appointment_date']))) ?>" required>
                    <button type="submit">Обновить запись</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>