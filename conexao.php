<?php
$host = 'sql308.infinityfree.com';
$db = 'if0_41877379_sistema_biologia';
$user = 'if0_41877379';
$pass = 'SwqAEFeE5dD6C';

try{

    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

}catch(PDOException $e){

    die($e->getMessage());

}
?>