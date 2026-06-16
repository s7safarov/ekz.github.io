<?php
session_start();
require_once('db/db.php');

$userRequests = $conn->prepare("
SELECT * FROM requests
WHERE user_id = ?
");

$userRequests->execute([
    $_SESSION['user']['id']
]);

$userRequests = $userRequests->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user'): ?>
        <p>Страница для авторизованных пользователей <a href="authPage.php">Вернуться</a> </p>
</body>
</html>
<?php
exit();
endif;
?>

    <h1>Личный кабинет</h1>

<form action="php/addRequest.php" method="POST">

    <select name="hall" required>
        <option>Зал</option>
        <option>Ресторан</option>
        <option>Летняя веранда</option>
        <option>Закрытая веранда</option>
    </select>

    <input type="date" name="date" required>

    <select name="payment" required>
        <option>Наличные</option>
        <option>Карта</option>
        <option>Перевод</option>
    </select>

    <button>Создать заявку</button>

</form>

<hr>

<?php foreach($userRequests as $request){ ?>

<div>

<p>Помещение: <?= $request['hall'] ?></p>

<p>Дата: <?= $request['date'] ?></p>

<p>Оплата: <?= $request['payment'] ?></p>

<p>Статус: <?= $request['status'] ?></p>

<a href="php/delRequest.php?id=<?= $request['id'] ?>">
Удалить
</a>

</div>

<hr>

<?php } ?>
<a href="php/logout.php">Выйти</a>
</body>
</html>