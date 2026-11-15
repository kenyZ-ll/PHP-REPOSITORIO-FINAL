<?php
define('SERVER_DB', '');
define('DB_USER', '');
define('DB_PASSWD', '');
define('DATABASE', '');
define('root', '');


$host = 'root';
$db = 'ProductosDB.sql';
$user = 'root'; // <-- Asegúrate de que no esté vacío
$password = ''; // <-- Pon la contraseña si la tiene

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $password);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}