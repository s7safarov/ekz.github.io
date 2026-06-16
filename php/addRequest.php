<?php

if(empty($_POST)){
    header("Location:../userPage.php?error=emptyFields");
    exit();
}

require_once '../db/db.php';

session_start();

$conn->prepare("
INSERT INTO requests
(user_id, hall, date, payment)
VALUES (?, ?, ?, ?)
")->execute([
    $_SESSION['user']['id'],
    $_POST['hall'],
    $_POST['date'],
    $_POST['payment']
]);

header("Location:../userPage.php?message=sendOk");
exit();