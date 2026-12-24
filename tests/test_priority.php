<?php

ini_set('display_errors', 1);

include __DIR__ . '/../config/database.php';
include __DIR__ . '/../classes/Priority.php';

$priorities = Priority::getAll($pdo);

foreach ($priorities as $priority) {
    echo "<br>";
    echo $priority->getIDpriority() . " - ";
    echo $priority->getPriority();
}

?>