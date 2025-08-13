<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="container">
        <div class="firsts">
            <header>
                <nav class="menu">
                    <ul class="menu-top">
                    <li class="menu-item">                    <div class="burger" onclick="toggleMenu()">
                        <div class="line"></div>
                        <div class="line"></div>
                        <div class="line"></div>
                    </div></li>
                    <li class="menu-item"><p class ="link">Меню</p></li>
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
                        <li><a href="./uslugi.php">Авторизация</a></li>
                        <li><a href="./reg.html">Регистрация</a></li>
                    </ul>
                </div>
                </nav> 
            </header>
          <div class="first-info">
            <h1 class="first-info-h1">Услуги компании по строительству и продаже загородных домов</h1>
          </div>
        </div>
        <div class="info-blok">
            <div class="info-blok-first">
               <div class="info-blok-first-text">
                <h2 class="info-blok-first-text-h">Проектирование</h2>
                <hr class="info-blok-first-text-hr">
               </div> 
               <div class="info-blok-first-items">
                <div class="info-blok-first-items-text">
                    <h3 class="info-blok-first-items-text-h3">Мы предлагаем услуги по проектированию загородных домов, которые включают в себя:</h3>
                    <li  class="info-blok-first-items-text-p">Индивидуальные проекты: Разработка уникальных архитектурных решений с учетом ваших пожеланий и потребностей.</li>
                    <li class="info-blok-first-items-text-p">Типовые проекты: Предоставление готовых проектов, которые можно адаптировать под ваши требования.</li>
                    <li  class="info-blok-first-items-text-p">Инженерные системы: Проектирование систем отопления, водоснабжения, электроснабжения и вентиляции.</li>
                    <li class="info-blok-first-items-text-p"> Ландшафтное проектирование: Создание концепции благоустройства территории вокруг дома, включая озеленение, размещение малых архитектурных форм и зон отдыха.</li>
                </div>
                <img src="./img/image 9.png" alt="">
               </div>
            </div>
            <div class="info-blok-first">
                <div class="info-blok-first-text">
                 <h2 class="info-blok-first-text-h">Строительство</h2>
                 <hr class="info-blok-first-text-hr">
                </div> 
                <div class="info-blok-first-items">
                    <img  class="info-blok-first-items-img" src="./img/image 20.png" alt="">
                 <div class="info-blok-first-items-text">
                    <h3 class="info-blok-first-items-text-h3">Мы осуществляем полный цикл строительства загородных домов, включая:</h3>
                    <li  class="info-blok-first-items-text-p">Фундаментные работы: Подбор и возведение фундамента в зависимости от типа грунта и особенностей проекта.</li>
                    <li class="info-blok-first-items-text-p">  Возведение стен и крыши: Использование современных строительных материалов и технологий для создания надежной конструкции.</li>
                    <li  class="info-blok-first-items-text-p">Отделочные работы: Внутренняя и внешняя отделка, включая штукатурку, покраску, укладку плитки и монтаж напольных покрытий.</li>
                    <li class="info-blok-first-items-text-p">  Монтаж инженерных систем: Установка систем отопления, водоснабжения, канализации и электрики, а также систем безопасности и автоматизации.</li>
                    <li class="info-blok-first-items-text-p">Сдача объекта "под ключ": Завершение всех работ и подготовка дома к заселению, включая оформление всех необходимых документов.</li>
                 </div>
                 
                </div>
             </div>
             <div class="info-blok-first">
                <div class="info-blok-first-text">
                 <h2 class="info-blok-first-text-h">Ландшафтный дизайн</h2>
                 <hr class="info-blok-first-text-hr3">
                </div> 
                <div class="info-blok-first-items">
                 <div class="info-blok-first-items-text">
                     <h3 class="info-blok-first-items-text-h3">Мы предлагаем услуги по ландшафтному дизайну, которые помогут создать гармоничное пространство вокруг вашего загородного дома:</h3>
                     <li  class="info-blok-first-items-text-p">Планировка участка: Разработка дизайна ландшафта с учетом рельефа, климата и ваших предпочтений.</li>
                   <li   class="info-blok-first-items-text-p">Озеленение: Подбор и высадка растений, которые идеально подойдут для вашего участка.</li>
                   <li   class="info-blok-first-items-text-p">Создание водоемов: Проектирование и строительство прудов, фонтанов и других водных объектов.</li>
                   <li   class="info-blok-first-items-text-p">Малые архитектурные формы: Установка беседок, террас, дорожек и ограждений, которые дополнят общий стиль участка.</li>
                   <li   class="info-blok-first-items-text-p">  Уход за участком: Предоставление услуг по обслуживанию и уходу за ландшафтными насаждениями, включая стрижку, полив и внесение удобрений.</li>
                    </div>
                 <img src="./img/image 21.png" alt="">
                </div>
             </div>
             <div class="blok-form">
                <div class="blok-form-item">
                    <div class="blok-form-item-text">
                        <h4 class="blok-form-item-text-h4">Запишитесь на консультацию!</h4>
                        <p class="blok-form-item-text-p">Внимание! Запись происходит только после авторизации пользователя.</p>
                    </div>
                    <form action="./form_data.php" class="blok-form-item-forms" method="post">
                        <div class="input">
                            <input class="blok-form-item-form-in" type="" placeholder="Почта:" name="email">
                            <input class="blok-form-item-form-in" type="" placeholder="Дом:" list="productName" name="house">
                            <datalist id="productName">
                                <option value="1">Солнечный дом</option>
                                <option value="2">Лесная хижина</option>
                                <option value="3">Морской коттедж</option>
                                <option value="4">Шале в горах</option>
                                <option value="5">Семейный дом</option>
                                <option value="6">Коттедж для отдыха</option>
                             </datalist>
                        </div>
                        <button  class="blok-form-item-form-btn">Отправить</button>
                    </form>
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
                                    <img class="foot-text-cosial-img" src="./img/whatsapp.svg" alt="">
                            </div>
                            <p class="foot-text-cosial-info">сайт носит исключительно информационный характер и ни при каких условиях не является публичной офертой</p>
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