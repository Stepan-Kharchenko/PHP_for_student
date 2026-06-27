<?php
    $title = 'Вход';
    require_once '../sql.php';
    $email=$_POST['email']; $pass=$_POST['pass'];
    $user = SQL\select('users',
    [],"email='$email' AND password='$pass'",[],true)[0];
    if ($user!=[])
        $header = 'Добро пожаловать, '.$user['last_name'].' '.$user['first_name'].'!';
    else {
        $header = 'Вы не в системе';
    } require_once '../blocks/head.php';
?>
<main>

</main>
<?php require_once '../blocks/foot.php'; ?>