<?php

session_start();
require_once('db/db.php');

$requests = $conn->query("
SELECT requests.*, users.fio
FROM requests
JOIN users ON requests.user_id = users.id
ORDER BY requests.id DESC
")->fetchAll();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/userStyle.css">
    <title>Document</title>
</head>
<body>
    <?php if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'): ?>
    <p>Доступ только для авторизрованных пользователей ! <a href="authPage.php">Вернуться</a></p>
</body>
</html>
<?php 
exit();
endif; 
?>
<h1>Панель администратора</h1>

<?php foreach($requests as $request){ ?>

<div>

<p>Пользователь: <?= $request['fio'] ?></p>

<p>Помещение: <?= $request['hall'] ?></p>

<p>Дата: <?= $request['date'] ?></p>

<p>Оплата: <?= $request['payment'] ?></p>

<p>Статус: <?= $request['status'] ?></p>

<a href="php/changeRequest.php?id=<?= $request['id'] ?>&status=Новая">
Новая
</a>

<a href="php/changeRequest.php?id=<?= $request['id'] ?>&status=Банкет назначен">
Назначен
</a>

<a href="php/changeRequest.php?id=<?= $request['id'] ?>&status=Банкет завершен">
Завершен
</a>

<a href="php/delRequest.php?id=<?= $request['id'] ?>">
Удалить
</a>

</div>

<hr>

<?php } ?>

<a href="php/logout.php">Выйти</a>
</body>
</html>