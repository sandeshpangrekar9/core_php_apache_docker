<?php

$host = getenv('MYSQL_HOST') ?: 'mysql';
$username = getenv('MYSQL_USER') ?: 'sandesh_mysql';
$password = getenv('MYSQL_PASSWORD') ?: 'Sandesh@123';
$database = getenv('MYSQL_DATABASE') ?: 'test_db';
$port = 3306;

$conn = mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

echo 'Hi.. MySQL connected successfully!';

?>