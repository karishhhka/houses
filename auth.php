<?php
session_start();

include "db.php";

function validate_input($data) {
    $data = filter_var($data, FILTER_DEFAULT);
    $data = htmlspecialchars($data);
    $data = trim($data);
    return $data;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    $email = validate_input($_POST['email']);
    $pass = validate_input($_POST['password']);
    
    if (empty($email) || empty($pass)) {
        $errors[] = 'Заполните все поля';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Проверка пароля
            if (password_verify($pass, $user['password'])) {
                // Сохранение данных пользователя в сессии
         
                $_SESSION['role'] = $user['role']; 

             
                if ($user['role'] == 1) {
                    header('Location: admin_panel/adminka.php'); 
                } else {
                    header('Location: profile.php'); 
                }
                exit();
            } else {
                $errors[] = 'Неверный пароль.';
            }
        } else {
            $errors[] = 'Пользователь не найден.';
        }
    } 

    // Вывод ошибок
    foreach ($errors as $error) {
        echo "<p>$error</p>";
    }
}
?>