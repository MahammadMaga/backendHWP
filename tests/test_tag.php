<?php

ini_set('display_errors', 1);

include __DIR__ . '/../config/database.php';
include __DIR__ . '/../classes/Tag.php';

$tags = Tag::getAll($pdo);

foreach ($tags as $tag) {
    echo "<br>";
    echo $tag->getIDtag() . " - ";
    echo $tag->getLabel();
}

?>