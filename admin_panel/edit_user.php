<?php include 'config.php'; 

if (!isset($_GET['id'])) {
    die("ID пользователя не указан.");
}

$id = $_GET['id'];

// Обновление пользователя
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $updated_at = date('Y-m-d');

    $stmt = $pdo->prepare("UPDATE users SET name = ?, surname = ?, email = ?, role = ?, password = ?, updated_at = ? WHERE id_users = ?");
    $stmt->execute([$name, $surname, $email, $role, $password, $updated_at, $id]);
    header("Location: manage_users.php");
    exit;
}

// Получение данных пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id_users = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Пользователь не найден.");
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование пользователя</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="adminka">
            <div class="adminka-header">
                <h1 class="adminka-header-h1">Редактирование пользователя</h1>
                <hr class="adminka-header-hr">
                <a class="adminka-header-a" href="manage_users.php">Назад</a>
            </div>
            <div class="adminka-info">
                <!-- Форма для редактирования пользователя -->
                <form method="POST">
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    <input type="text" name="surname" value="<?= htmlspecialchars($user['surname']) ?>" required>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    <input type="number" name="role" value="<?= htmlspecialchars($user['role']) ?>" required>
                    <input type="password" name="password" placeholder="Новый пароль" required>
                    <button type="submit">Обновить пользователя</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>