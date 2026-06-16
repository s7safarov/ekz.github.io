<?php 

if($_SERVER['REQUEST_METHOD'] == 'post'){
    http_response_code(405);
    exit();
}

if(empty($_POST)){
    header('Location: ../regPage.php?error=emptyFields');
    exit();
}

require_once '../db/db.php';

$newUser = $conn->prepare("INSERT INTO users (login, password, fio, tel, email) VALUES (?,?,?,?,?)")->execute([
    $_POST['login'],
    password_hash($_POST['password'], PASSWORD_DEFAULT),
    $_POST['fio'],
    $_POST['tel'],
    $_POST['email']
]);

header('Location: ../authPage.php?message=regOk');
exit();