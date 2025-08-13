<?php include 'config.php'; 

// Обработка удаления
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id_users = ?");
    $stmt->execute([$id]);
}

// Обработка добавления
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $created_at = date('Y-m-d');
    $updated_at = date('Y-m-d');

    $stmt = $pdo->prepare("INSERT INTO users (name, surname, email, role, password, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $surname, $email, $role, $password, $created_at, $updated_at]);
}

// Получение всех пользователей
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="adminka">
            <div class="adminka-header">
                <h1 class="adminka-header-h1">Управление пользователями</h1>
                <hr class="adminka-header-hr">
                <a class="adminka-header-a" href="adminka.php">Назад</a>
            </div>
            <div class="adminka-info">
                <!-- Форма для добавления нового пользователя -->
                <form method="POST">
                    <input type="text" name="name" placeholder="Имя" required>
                    <input type="text" name="surname" placeholder="Фамилия" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="number" name="role" placeholder="Роль (0 или 1)" required>
                    <input type="password" name="password" placeholder="Пароль" required>
                    <button type="submit" name="add_user">Добавить пользователя</button>
                </form>

                <!-- Таблица пользователей -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Фамилия</th>
                            <th>Email</th>
                            <th>Роль</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['id_users']) ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['surname']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                                <td>
                                    <a href="edit_user.php?id=<?= $user['id_users'] ?>">Редактировать</a>
                                    <a href="?delete=<?= $user['id_users'] ?>" onclick="return confirm('Вы уверены?')">Удалить</a>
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