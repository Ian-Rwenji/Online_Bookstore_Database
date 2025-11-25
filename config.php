<?php
//config.php file for database connection

define('DB_HOST', 'localhost');
define('DB_NAME', 'bookstore_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', '/bookstore/');

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if($conn->connect_error){
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
