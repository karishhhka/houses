<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $question = filter_var(trim($_POST["question"]), FILTER_SANITIZE_STRING);

    // Проверяем, что почта и вопрос не пустые
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Некорректный адрес электронной почты.']);
        exit;
    }

    if (empty($question)) {
        echo json_encode(['success' => false, 'message' => 'Вопрос не может быть пустым.']);
        exit;
    }

    // Проверка наличия почты в базе данных
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Адрес электронной почты не найден.']);
        exit;
    }

    // Настройки почтового сервера
    $to = 'gridnevakk05@gmail.com'; // Замените на ваш адрес
    $subject = 'Новый вопрос от пользователя';
    $message = "Email: $email
Вопрос: $question";
    $headers = "From: $email\r
";

    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Не удалось отправить сообщение.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса.']);
}

$conn->close();
?>
