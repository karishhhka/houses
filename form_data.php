<?php
include 'db.php';
// Проверка наличия email пользователя в таблице users
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? ''); // Удаляем пробелы

    if (empty($email)) {
        echo "Email не может быть пустым.";
        exit;
    }

    $sql_check_email = "SELECT * FROM users WHERE email = ?"; // Исправлено
    $stmt_email = $mysqli->prepare($sql_check_email);
    $stmt_email->bind_param("s", $email);
    $stmt_email->execute();
    $result = $stmt_email->get_result(); // Используем get_result для получения результата

    if ($result->num_rows > 0) {
        // Если email найден в таблице users
        $user_row = $result->fetch_assoc();
        $id_users = $user_row['id_users'];

        // Получаем данные из формы
        $id_houses = $_POST['house']; // ID дома

        $appointment_date = date('Y-m-d H:i:s'); // Дата и время назначения
        $created_at = date('Y-m-d H:i:s');
        $updated_at = $created_at;

        // Подготовка и выполнение SQL-запроса для вставки данных
        $stmt = $mysqli->prepare("INSERT INTO appointments (id_users, id_houses, appointment_date, created_at, updated_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $id_users, $id_houses, $appointment_date, $created_at, $updated_at);

        if ($stmt->execute()) {
            echo "Запись на просмотр дома успешно добавлена!";
        } else {
            echo "Ошибка: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Пользователь с таким email не найден.";
    }

    $stmt_email->close();
}

$mysqli->close();
?>

