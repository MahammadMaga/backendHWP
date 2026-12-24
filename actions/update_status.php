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
$idStatus = filter_var($_POST['idStatus'] ?? null, FILTER_VALIDATE_INT);

if (!$idTask || !$idStatus || $idTask <= 0 || $idStatus <= 0) {
    setFlash('error', 'Invalid task or status selection.');
    header('Location: ../dashboard.php');
    exit;
}

$statusCheck = $pdo->prepare("SELECT COUNT(*) FROM STATUSES WHERE idStatus = :idStatus");
$statusCheck->execute([':idStatus' => $idStatus]);

if ((int)$statusCheck->fetchColumn() !== 1) {
    setFlash('error', 'The selected status does not exist.');
    header('Location: ../dashboard.php');
    exit;
}

try {
    $task = new Task('Temporary', null, date('Y-m-d'), null, 1, 1, 1, 1);

    $task->setIDtask($idTask);

    $task->updateStatus($pdo, $idStatus);
    setFlash('success', 'Task status updated successfully!');
} catch (Throwable $e) {
    error_log($e->getMessage());
    setFlash('error', 'Could not update task status.');
}

header('Location: ../dashboard.php');
exit;