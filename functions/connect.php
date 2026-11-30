<?php
$connect = new mysqli("localhost", "root", "", "holiday_agency");

if ($connect->connect_error) {
    die("Ошибка подключения к базе данных: " . $connect->connect_error);
}

$connect->set_charset("utf8mb4");
session_start();
?>