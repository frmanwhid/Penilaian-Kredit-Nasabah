<?php
// config.php
session_start();


define('DB_HOST','localhost');
define('DB_NAME','kredit_app');
define('DB_USER','root');
define('DB_PASS','');


function getPDO(){
static $pdo = null;
if($pdo === null){
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$pdo = new PDO($dsn, DB_USER, DB_PASS, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
}
return $pdo;
}


function isLoggedIn(){
return !empty($_SESSION['user']);
}


function requireLogin(){
if(!isLoggedIn()){
header('Location: index.php');
exit;
}
}
?>