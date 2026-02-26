<?php

$server = 'localhost';
$user = 'root';
$password = '';
$db_name = 'web_app';

$conn = new MySQLi($server,$user,$password,$db_name);

if ($conn->connect_error){
    die('Database connection error: ' .$conn->connect_error);
}
?>