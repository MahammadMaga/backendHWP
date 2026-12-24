<?php

ini_set('display_errors', 1);

include __DIR__ . '/../config/database.php';
include __DIR__ . '/../classes/Difficulty.php';

$difficulties = Difficulty::getAll($pdo);

foreach ($difficulties as $difficulty) {
    echo "<br>";
    echo $difficulty->getIDdifficulty() . " - ";
    echo $difficulty->getDifficulty();
}

?>