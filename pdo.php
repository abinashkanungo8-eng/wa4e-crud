<?php
$pdo = new PDO(
    'mysql:host=sql211.infinityfree.com;port=3306;dbname=if0_42433218_misc',
    'if0_42433218',
    'Theak9937'
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>