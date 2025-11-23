<?php
// Просте підключення до MySQL.
// Замініть параметри під вашу БД.
$conn = new mysqli('localhost', 'root', '', 'lab1');

if ($conn->connect_error) {
    die('Помилка підключення до БД: ' . $conn->connect_error);
}
