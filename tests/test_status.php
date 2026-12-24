<?php

ini_set('display_errors', 1);

include __DIR__ . '/../config/database.php';
include __DIR__ . '/../classes/Status.php';

$statuses = Status::getAll($pdo);

foreach ($statuses as $status) {
    echo "<br>";
    echo $status->getIDstatus() . " - ";
    echo $status->getStatus();
}

?>