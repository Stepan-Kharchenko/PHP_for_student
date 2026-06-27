<?php
    $title = 'Главная';
    $header = 'Главная страница';
    require_once 'blocks/head.php';
?>
<main>
    <h2>Приветствую, это веб приложение для помощи учителям физики и математики</h2>
    <div class="center">
        <button onclick="window.location.href='/studentproject/login/registration.php'" class="button-onclick">Регистрация</button>
        <button onclick="window.location.href='/studentproject/login/login.php'" class="button-onclick">Вход</button>
    </div>
</main>
<?php require_once 'blocks/foot.php'; ?>