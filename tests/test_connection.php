<?php
ini_set("display_errors", 1);
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("SELECT * FROM TASKS");

$tasks = $stmt->fetchAll();

echo "<pre>";
print_r($tasks);
echo "</pre>";

?>