<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Добавление нового пользователя
    if (isset($_POST['add_user'])) {
        $name = $_POST['name'];
        $surname = $_POST['surname'];
        $email = $_POST['email'];
        $role = $_POST['role'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (name, surname, email, role, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $surname, $email, $role, $password]);
    }
}

// Получение всех пользователей
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Управление пользователями</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Имя" required>
    <input type="text" name="surname" placeholder="Фамилия" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="number" name="role" placeholder="Роль" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <button type="submit" name="add_user">Добавить пользователя</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Фамилия</th>
        <th>Email</th>
        <th>Роль</th>
        <th>Действия</th>
    </tr>
    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= $user['id_users'] ?></td>
        <td><?= $user['name'] ?></td>
        <td><?= $user['surname'] ?></td>
        <td><?= $user['email'] ?></td>
        <td><?= $user['role'] ?></td>
        <td>
            <a href="edit_user.php?id=<?= $user['id_users'] ?>">Редактировать</a>
            <a href="delete_user.php?id=<?= $user['id_users'] ?>">Удалить</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
