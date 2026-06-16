<?php 

if(empty($_POST)){
    header('Location: ../authPage.php?error=emptyFields');
    exit();
}

require_once '../db/db.php';

$checkUser = $conn->prepare("SELECT * FROM users WHERE login = ?");
$checkUser->execute([
    $_POST['login']
]);

$checkUser = $checkUser->fetch();

if(!$checkUser || !password_verify($_POST['password'], $checkUser['password'])){
    header('Location: ../authPage.php?error=wrongUser');
    exit();
}

session_start();

unset($checkUser['password']);

$_SESSION['user'] = $checkUser;

if($checkUser['role'] == 'user')
    $homePage = '../userPage.php';
if($checkUser['role'] == 'admin')
    $homePage = '../adminPage.php';

header('Location:' .$homePage);
exit();