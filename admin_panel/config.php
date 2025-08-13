<?php
// Проверка подключения
try {
    $pdo = new PDO("mysql:host=localhost;dbname=house", 'root', '');
} catch (PDOException $e){
    die($e->getMessage());
}
?>