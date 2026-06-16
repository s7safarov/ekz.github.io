<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="php/auth.php" method="POST">
        <h2>Авторизация</h2>
        <label for="login">Введите логин</label>
        <input type="text" name="login" id="login" placeholder="Введите логин" required>

        <label for="password">Введите пароль</label>
        <input type="password" name="password" id="password" placeholder="Введите пароль" required>
        

        <input type="submit" value="Войти">

        <div class="flex">
            <p>Ещё нет аккаунта?</p>
            <a href="regPage.php">Зарегистрироваться</a>
        </div>
    
    </form>

    <a href="m.php">й</a>
</body>
</html>