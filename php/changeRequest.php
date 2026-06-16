<?php

session_start();
require_once '../db/db.php';

if(!isset($_SESSION['user'])){
    http_response_code(403);
    exit();
}

$conn->prepare("
UPDATE requests
SET status = ?
WHERE id = ?
")->execute([
    $_GET['status'],
    $_GET['id']
]);

header('Location: ../adminPage.php?message=changeOk');
exit();