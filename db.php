<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'guestbook_db';
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Помилка підключення: " . mysqli_connect_error());
}
