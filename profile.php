<?php
include 'db.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Получение ID текущего пользователя (например, из сессии)
    session_start();
    if (!isset($_SESSION['user_id'])) {
        die("Пользователь не авторизован.");
    }
    $user_id = $_SESSION['user_id'];

    // Запрос данных пользователя
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id_users = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("Пользователь не найден.");
    }

    // Запрос данных о записи на встречу
    $stmt = $pdo->prepare("
        SELECT a.appointment_date, h.name AS house_name, h.address AS house_address
        FROM appointments a
        JOIN houses h ON a.id_houses = h.id_houses
        WHERE a.id_users = ?
    ");
    $stmt->execute([$user_id]);
    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="hed">
            <header>
                <nav class="menus">
                    <ul class="menu-top">
                        <li class="menu-item">
                            <div class="burger" onclick="toggleMenu()">
                                <div class="line"></div>
                                <div class="line"></div>
                                <div class="line"></div>
                            </div>
                        </li>
                        <li class="menu-item"><p class="link">Меню</p></li>
                        <li class="menu-item"><a href=""><img class="logo" src="./img/144fcf2d08d64d2293b9a18136869645-free 1.png" alt=""></a></li>
                        <li class="menu-item"><a href=""><img class="cosial" src="./img/viber.svg" alt=""></a></li>
                        <li class="menu-item"><a href=""><img class="cosial" src="./img/whatsapp.svg" alt=""></a></li>
                        <li class="menu-item"><a href=""><img class="cosial" src="./img/telegram.svg" alt=""></a></li>
                        <li class="menu-item"><p class="link">+8968783989</p></li>
                    </ul>

                    <div class="burger-menu" id="burger-menu">
                        <p class="burger-menu-p">Меню</p>
                        <ul>
                            <li><a href="./index.html">Главная</a></li>
                            <li><a href="./uslugi.html">Услуги</a></li>
                            <li><a href="./info.html">Блог</a></li>
                            <li><a href="./products.html">Каталог</a></li>
                            <li><a href="./auth.html">Авторизация</a></li>
                            <li><a href="./reg.html">Регистрация</a></li>
                        </ul>
                    </div>
                </nav>
            </header>
        </div>
        <div class="lich">
            <div class="lich-headrer">
                <h1 class="lich-headrer-h1">Личный кабинет</h1>
                <hr class="lich-headrer-hr">
            </div>
            <div class="lich-items">
                <div class="lich-items-blok">
                    <img src="./img/Male User.png" alt="">
                    <div class="lich-items-blok-info">
                        <p>Имя:</p>
                        <p class="lich-items-blok-info-p"><?= htmlspecialchars($user['name']) ?></p>
                    </div>
                    <div class="lich-items-blok-info">
                        <p>Фамилия:</p>
                        <p class="lich-items-blok-info-p"><?= htmlspecialchars($user['surname']) ?></p>
                    </div>
                    <div class="lich-items-blok-info">
                        <p>Почта:</p>
                        <p class="lich-items-blok-info-p"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                </div>
                <div class="lich-items-blok">
                    <h2 class="lich-items-blok-h2">Запись на консультацию</h2>
                    <?php if ($appointment): ?>
                        <div class="lich-items-blok-info">
                            <p>Выбранный участок:</p>
                            <p class="lich-items-blok-info-p"><?= htmlspecialchars($appointment['house_name']) ?></p>
                        </div>
                        <div class="lich-items-blok-info">
                            <p>Адрес:</p>
                            <p class="lich-items-blok-info-p"><?= htmlspecialchars($appointment['house_address']) ?></p>
                        </div>
                        <div class="lich-items-blok-info">
                            <p>Дата:</p>
                            <p class="lich-items-blok-info-p"><?= htmlspecialchars($appointment['appointment_date']) ?></p>
                        </div>
                    <?php else: ?>
                        <p class="lich-items-blok-info-p">Нет активных записей на консультацию.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <footer>
            <div class="foot">
                <img class="foot-obl" src="./img/Frame 32.png" alt="">
                <div class="foot-info">
                    <div class="foot-info-items">
                        <div class="foot-info-items-logo">
                            <img src="./img/144fcf2d08d64d2293b9a18136869645-free 2.png" alt="">
                        </div>
                        <div class="foot-text">
                            <div class="foot-text-cosial">
                                <p class="foot-text-cosial-tel">+89687824989</p>
                                <img class="foot-text-cosial-img" src="./img/viber.svg" alt="">
                                <img class="foot-text-cosial-img" src="./img/whatsapp.svg" alt="">
                                <img class="foot-text-cosial-img" src="./img/telegram.svg" alt="">
                            </div>
                            <p class="foot-text-cosial-info">Сайт носит исключительно информационный характер и ни при каких условиях не является публичной офертой.</p>
                        </div>
                        <div class="">
                            <img src="./img/image 11.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <script src="./burger.js"></script>
</body>
</html>