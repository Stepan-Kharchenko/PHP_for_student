<?php
    $title = 'Вход';
    $header = 'Чтобы войти, введите email и пароль';
    require_once '../blocks/head.php';
?>
<main>
    <form method="post" action="logend.php" class="center">
        <input type="email" name="email" placeholder="Ваш email" required>
        <input type="password" name="pass" placeholder="Введите пароль" required>
        <button type="submit">Войти</button>
    </form>
</main>
<?php require_once '../blocks/foot.php'; ?>