<?php
session_start();

include "db.php"; 

function validate_input($data) {
    $data = filter_var($data, FILTER_DEFAULT);
    $data = htmlspecialchars($data);
 
    return $data;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];

    $name = validate_input($_POST['name']);
    $surname = validate_input($_POST['surname']);
    $email = validate_input($_POST['email']);
    $pass = validate_input($_POST['pass']);
    $doppass = validate_input($_POST['doppass']);

    if (empty($name) || empty($surname) || empty($email) || empty($pass) || empty($doppass)) {
        $errors[] = 'Заполните все поля';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Некорректный формат email адреса';
    }
    if (!preg_match("#[a-zA-Z]#", $pass) || !preg_match("#\d#", $pass) || !preg_match("#\W#", $pass)) {
        $errors[] = 'Пароль должен содержать буквы латинского алфавита, цифры и хотя бы один спецсимвол.';
    }
    if ($pass != $doppass) {
        $errors[] = 'Пароли не совпадают';
    }

    if (empty($errors)) {
        $selectem = $pdo->prepare("SELECT * FROM `users` WHERE `email` = :email"); 
        $selectem->bindParam(':email', $email);
        $selectem->execute();
        if ($selectem->fetch()) {
            $errors[] = 'Такая почта уже существует';
        } else {
            $password = password_hash($pass, PASSWORD_DEFAULT);
            $created_at = date('Y-m-d H:i:s');
            $updated_at = $created_at;
            
            $stmt = $pdo->prepare("INSERT INTO `users` (`name`, `surname`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES (:name, :surname, :email, :password, '0', :created_at, :updated_at)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':surname', $surname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':created_at', $created_at);
            $stmt->bindParam(':updated_at', $updated_at);
            $stmt->execute();
            header('location: auth.html');
            exit();
        }
    }

    // Вывод ошибок
    foreach ($errors as $error) {
        echo "<p>$error</p>";
    }
}

?>