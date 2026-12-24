<?php

include __DIR__ . '/../includes/security.php';
include __DIR__ . '/../config/database.php';

include __DIR__ . '/../classes/Task.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!verifyCsrfToken()) {
    setFlash('error', 'Invalid or expired form token. Please try again.');
    header('Location: ../index.php');
    exit;
}

try {

    // Retrieve form data
    $taskName = trim($_POST['taskName'] ?? '');
    $taskDescription = trim($_POST['taskDescription'] ?? '');

    $startDate = $_POST['startDate'] ?? '';
    $endDate = trim($_POST['endDate'] ?? '');

    $idPriority = filter_var($_POST['idPriority'] ?? null, FILTER_VALIDATE_INT);
    $idStatus = filter_var($_POST['idStatus'] ?? null, FILTER_VALIDATE_INT);
    $idDifficulty = filter_var($_POST['idDifficulty'] ?? null, FILTER_VALIDATE_INT);

    $categoryIDs = $_POST['categoryIDs'] ?? [];
    $tagIDs = $_POST['tagIDs'] ?? [];

    // Basic validation
    if ($taskName === '' || $startDate === '') {
        throw new InvalidArgumentException("Task name and start date are required.");
    }

    $start = DateTime::createFromFormat('!Y-m-d', $startDate);
    if (!$start || $start->format('Y-m-d') !== $startDate) {
        throw new InvalidArgumentException("Invalid start date.");
    }

    if ($endDate !== '') {
        $end = DateTime::createFromFormat('!Y-m-d', $endDate);
        if (!$end || $end->format('Y-m-d') !== $endDate) {
            throw new InvalidArgumentException("Invalid deadline.");
        }
        if ($endDate < $startDate) {
            throw new InvalidArgumentException("Deadline cannot be before the start date.");
        }
    }

    if (!$idPriority || !$idStatus || !$idDifficulty) {
        throw new InvalidArgumentException("Invalid priority, status or difficulty.");
    }

    if (!is_array($categoryIDs) || !is_array($tagIDs)) {
        throw new InvalidArgumentException("Invalid categories or tags.");
    }

    // Validate category IDs
    foreach ($categoryIDs as $id) {
        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int)$id <= 0) {
            throw new InvalidArgumentException("Invalid category.");
        }
    }

    // Validate tag IDs
    foreach ($tagIDs as $id) {
        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int)$id <= 0) {
            throw new InvalidArgumentException("Invalid tag.");
        }
    }

    $categoryIDs = array_map('intval', $categoryIDs);
    $tagIDs = array_map('intval', $tagIDs);

    // Create Task object
    $task = new Task(
        $taskName,
        $taskDescription === '' ? null : $taskDescription,
        $startDate,
        $endDate === '' ? null : $endDate,
        1,
        $idStatus,
        $idDifficulty,
        $idPriority
    );

    $task->setCategoryIDs($categoryIDs);
    $task->setTagIDs($tagIDs);

    // Insert task and relationships
    $pdo->beginTransaction();

    $task->create($pdo);
    $task->addCategories($pdo);
    $task->addTags($pdo);

    $pdo->commit();

    setFlash('success', "Task created successfully!");

    header('Location: ../dashboard.php');
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    $message = $e instanceof InvalidArgumentException
        ? $e->getMessage()
        : "Could not create task. Please check your inputs.";

    setFlash('error', $message);

    header('Location: ../index.php');
    exit;
}