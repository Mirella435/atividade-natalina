<?php


$pdo = new PDO("mysql:host=localhost;dbname=login_hash;charset=utf8mb4", "root", "12345678");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);