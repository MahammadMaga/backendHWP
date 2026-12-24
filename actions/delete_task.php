<?php

include __DIR__ . '/../includes/security.php';
include __DIR__ . '/../config/database.php';
include __DIR__ . '/../classes/Task.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../dashboard.php');
    exit;
}

if (!verifyCsrfToken()) {
    setFlash('error', 'Invalid or expired form token. Please try again.');
    header('Location: ../dashboard.php');
    exit;
}

$idTask = filter_var($_POST['idTask'] ?? null, FILTER_VALIDATE_INT);

if (!$idTask || $idTask <= 0) {
    header('Location: ../dashboard.php');
    exit;
}

try {
    $task = new Task('Temporary', null, date('Y-m-d'), null, 1, 1, 1, 1);

    $task->setIDtask($idTask);
    $task->delete($pdo);
    setFlash('success', 'Task deleted successfully!');

} catch (Throwable $e) {
    error_log($e->getMessage());
    setFlash('error', 'Could not delete task.');
}

header('Location: ../dashboard.php');
exit;