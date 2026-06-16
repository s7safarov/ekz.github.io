<?php
session_start();
require_once '../db/db.php';
if(!$_SESSION['user']){
    http_response_code(403);
    exit();
}

$id = $_GET['id'];

$conn->prepare("
DELETE FROM requests
WHERE id = ?
")->execute([$id]);

header('Location: ../userPage.php?message=deleteOk');
exit();