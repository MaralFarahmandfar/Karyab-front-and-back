<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'karyab';

$mysqli = new mysqli($host, $username, $password, $dbname);

if ($mysqli->connect_error) {
    die("خطا در اتصال به دیتابیس: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");

session_start();
?>