<?php

ini_set('display_errors', 1);

include __DIR__ . '/../config/database.php';
include __DIR__ . '/../classes/Category.php';

$categories = Category::getAll($pdo);

foreach ($categories as $category) {
    echo "<br>";
    echo $category->getIDcategory() . " - ";
    echo $category->getCategory();
}

?>