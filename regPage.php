<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="php/reg.php" method="POST">
        <h2>Регистрация</h2>
        <label for="login">Введите логин</label>
        <input type="text" name="login" id="login" placeholder="Введите логин" required>

        <label for="password">Введите пароль</label>
        <input type="password" name="password" id="password" placeholder="Введите пароль" required>

        <label for="fio">Введите ФИО</label>
        <input type="text" name="fio" id="fio" placeholder="Введите ФИО" required>

        <label for="tel">Введите телефон</label>
        <input type="text" name="tel" id="tel" placeholder="Введите телефон" required>

        <label for="email">Введите email</label>
        <input type="email" name="email" id="email" placeholder="Введите email" required>
        

        <input type="submit" value="Создать пользователя">

         <div class="flex">
            <p>Уже есть аккаунт?</p>
            <a href="authPage.php">Войти</a>
        </div>
    
    </form>
</body>
</html>