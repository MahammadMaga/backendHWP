<?php

$envPath = dirname(__DIR__) . '/.env';

if (!file_exists($envPath)) {
    error_log("Environment configuration file not found.");
    die("Application configuration error.");
}

$env = parse_ini_file($envPath);

if ($env === false) {
    error_log("Could not read environment configuration.");
    die("Application configuration error.");
}

$host = $env['DB_HOST'] ?? '';
$db = $env['DB_NAME'] ?? '';
$username = $env['DB_USER'] ?? '';
$password = $env['DB_PASSWORD'] ?? '';

if ($host === '' || $db === '' || $username === '' || $password === '') {
    error_log("Database configuration is incomplete.");
    die("Application configuration error.");
}

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Database connection failed.");
}