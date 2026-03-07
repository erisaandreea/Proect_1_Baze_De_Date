<?php
$dbms = 'mysql';
$host = 'mysql_db';   // sau 'localhost' dacă nu folosești docker
$db   = 'utilizatori';
$user = 'root';
$pass = 'toor';

$dsn = "$dbms:host=$host;dbname=$db;charset=utf8mb4";

$con = new PDO($dsn, $user, $pass);
?>