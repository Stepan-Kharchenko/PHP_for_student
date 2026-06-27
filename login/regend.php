<?php
    $title = 'Регистрация';
    try{
        require '../sql.php';
        SQL\insert('users',['first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'], 'class' => $_POST['class'],
        'email' => $_POST['email'], 'password' => $_POST['pass']],true);
        $header = 'Вы зарегестрированы';
    } catch (Exception $e){
        $header = 'Что-то пошло не так';
    }
    require_once '../blocks/head.php';
?>
<main>
    <div class="center">
        <button onclick="window.location.href='/studentproject/login/login.php'" class="button-onclick">Вход</button>
        <button onclick="window.location.href='/studentproject'" class="button-onclick">Главная</button>
    </div>
</main>
<?php require_once '../blocks/foot.php'; ?>