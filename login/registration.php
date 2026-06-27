<?php
    $title = 'Регистрация';
    $header = 'Заполните формы регистрации';
    require_once '../blocks/head.php';
?>
<main>
    <form method="post" action="regend.php" class="center">
        <input type="text" name="first_name" placeholder="Ваше имя" required>
        <input type="text" name="last_name" placeholder="Ваша фамилия" required>
        <input type="email" name="email" placeholder="Ваш email" required>
        <input type="password" name="pass" placeholder="Введите пароль" required> <br>
        <label style="font-family:'Courier New', Courier, monospace">
            Класс/курс:
        </label>
        <select name="class">
            <?php
               for ($i=1;$i<=11;$i++){
                   echo "<option value=$i>$i</option>";
               }
            ?>
        </select> <button type="submit">"Отправить</button>
    </form>
</main>
<?php require_once '../blocks/foot.php'; ?>