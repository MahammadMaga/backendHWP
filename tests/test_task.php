<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include __DIR__ . '/../config/database.php';
include __DIR__ . '/../classes/Task.php';

$tasks = Task::getAll($pdo);

echo "<h2>All Tasks</h2>";

foreach ($tasks as $task) {

    echo "<h3>" . htmlspecialchars($task['taskName']) . "</h3>";

    echo "ID: " . $task['idTask'] . "<br>";
    echo "Description: " . htmlspecialchars($task['taskDescription'] ?? '') . "<br>";
    echo "Start Date: " . $task['startDate'] . "<br>";
    echo "End Date: " . ($task['endDate'] ?? 'Not specified') . "<br>";

    echo "Status: " . htmlspecialchars($task['status']) . "<br>";
    echo "Priority: " . htmlspecialchars($task['priority']) . "<br>";
    echo "Difficulty: " . htmlspecialchars($task['difficulty']) . "<br>";

    echo "Categories: ";

    if (!empty($task['categories'])) {
        echo htmlspecialchars(implode(', ', $task['categories']));
    } else {
        echo "None";
    }

    echo "<br>Tags: ";

    if (!empty($task['tags'])) {
        echo htmlspecialchars(implode(', ', $task['tags']));
    } else {
        echo "None";
    }

    echo "<hr>";
}

$task = new Task(
    "Updated Test Task",
    "Testing the update method",
    date('Y-m-d'),
    null,
    1,
    2, // In progress
    1, // Easy
    2  // Important
);

$task->setIDtask(10); // Replace 10 with an existing task ID

$task->update($pdo);

echo "Task updated successfully!";

$task = new Task(
    "Temporary",
    null,
    date('Y-m-d'),
    null,
    1,
    1,
    1,
    1
);

$task->setIDtask(10);

if ($task->delete($pdo)) {
    echo "Task deleted successfully!";
} else {
    echo "Task not found.";
}