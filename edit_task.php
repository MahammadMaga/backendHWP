<?php

include __DIR__ . '/includes/security.php';
include __DIR__ . '/config/database.php';

$idTask = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$idTask || $idTask <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Get task information
$stmt = $pdo->prepare("SELECT * FROM TASKS WHERE idTask = :idTask");
$stmt->execute([':idTask' => $idTask]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: dashboard.php');
    exit;
}

// Get selected categories
$stmt = $pdo->prepare(
    "SELECT idCategory FROM TO_CONTAIN WHERE idTask = :idTask"
);
$stmt->execute([':idTask' => $idTask]);
$selectedCategories = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

// Get selected tags
$stmt = $pdo->prepare(
    "SELECT idTag FROM TO_ASSOCIATE WHERE idTask = :idTask"
);
$stmt->execute([':idTask' => $idTask]);
$selectedTags = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

// Get dropdown options
$categories = $pdo->query("SELECT * FROM CATEGORIES")->fetchAll();
$priorities = $pdo->query("SELECT * FROM PRIORITIES")->fetchAll();
$statuses = $pdo->query("SELECT * FROM STATUSES")->fetchAll();
$difficulties = $pdo->query("SELECT * FROM DIFFICULTIES")->fetchAll();
$tags = $pdo->query("SELECT * FROM TAGS")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Task</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header, footer {
            background-color: #4c90af;
            color: white;
            text-align: center;
            padding: 1rem;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        form {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 8px hsla(0, 87%, 3%, 0.102);
            display: grid;
            gap: 1rem;
        }

        label {
            font-weight: bold;
            margin-bottom: 0.5rem;
            display: block;
        }

        input[type="text"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 0.5rem;
            border-radius: 5px;
            border: 2px solid black;
            font-size: 1rem;
        }

        input[type="checkbox"] {
            width: auto;
            margin-right: 0.4rem;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            background: linear-gradient(to right, rgb(255, 255, 255), rgb(142, 142, 254));
            color: black;
            border: 2px solid black;
            padding: 0.75rem;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background: linear-gradient(to left, rgb(255, 255, 255), rgb(142, 142, 254));
        }

        @media (max-width: 640px) {
            form {
                padding: 1rem;
            }
        }
    </style>

</head>

<body>

    <header>
        <h1>Edit Task</h1>
    </header>

    <main>

        <form action="actions/update_task.php" method="POST">

            <input
                type="hidden"
                name="idTask"
                value="<?= (int)$task['idTask'] ?>"
            >

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

            <label for="taskName">Task Name</label>

            <input
                type="text"
                id="taskName"
                name="taskName"
                placeholder="Enter task name"
                maxlength="50"
                value="<?= htmlspecialchars($task['taskName']) ?>"
                required
            >

            <label for="taskDescription">Description</label>

            <textarea
                id="taskDescription"
                name="taskDescription"
                placeholder="Enter task description"
            ><?= htmlspecialchars($task['taskDescription'] ?? '') ?></textarea>

            <label for="startDate">Start Date</label>

            <input
                type="date"
                id="startDate"
                name="startDate"
                value="<?= htmlspecialchars($task['startDate']) ?>"
                required
            >

            <label for="endDate">Deadline</label>

            <input
                type="date"
                id="endDate"
                name="endDate"
                value="<?= htmlspecialchars($task['endDate'] ?? '') ?>"
                min="<?= htmlspecialchars($task['startDate']) ?>"
            >

            <label for="idPriority">Priority</label>

            <select id="idPriority" name="idPriority" required>

                <option value="">--Select Priority--</option>

                <?php foreach ($priorities as $priority): ?>

                    <option
                        value="<?= (int)$priority['idPriority'] ?>"
                        <?= $task['idPriority'] == $priority['idPriority'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($priority['priority']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label for="idStatus">Status</label>

            <select id="idStatus" name="idStatus" required>

                <option value="">--Select Status--</option>

                <?php foreach ($statuses as $status): ?>

                    <option
                        value="<?= (int)$status['idStatus'] ?>"
                        <?= $task['idStatus'] == $status['idStatus'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($status['status']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label for="idDifficulty">Difficulty</label>

            <select id="idDifficulty" name="idDifficulty" required>

                <option value="">--Select Difficulty--</option>

                <?php foreach ($difficulties as $difficulty): ?>

                    <option
                        value="<?= (int)$difficulty['idDifficulty'] ?>"
                        <?= $task['idDifficulty'] == $difficulty['idDifficulty'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($difficulty['difficulty']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Categories</label>

            <div id="categoriesContainer">

                <?php foreach ($categories as $category): ?>

                    <label style="display:block; font-weight:normal;">

                        <input
                            type="checkbox"
                            name="categoryIDs[]"
                            value="<?= (int)$category['idCategory'] ?>"
                            <?= in_array((int)$category['idCategory'], $selectedCategories, true) ? 'checked' : '' ?>
                        >

                        <?= htmlspecialchars($category['category']) ?>

                    </label>

                <?php endforeach; ?>

            </div>

            <label>Tags</label>

            <div id="tagsContainer">

                <?php foreach ($tags as $tag): ?>

                    <label style="display:block; font-weight:normal;">

                        <input
                            type="checkbox"
                            name="tagIDs[]"
                            value="<?= (int)$tag['idTag'] ?>"
                            <?= in_array((int)$tag['idTag'], $selectedTags, true) ? 'checked' : '' ?>
                        >

                        <?= htmlspecialchars($tag['label']) ?>

                    </label>

                <?php endforeach; ?>

            </div>

            <button type="submit">Save Changes</button>

            <a
                href="dashboard.php"
                style="text-align:center; display:block; margin-top:1rem;"
            >
                Cancel
            </a>

        </form>

    </main>

    <footer>
        <p>&copy; 2026 Mahammad Javadzade. All rights reserved.</p>
    </footer>

    <script>
        const startDateInput = document.getElementById('startDate');
        const deadlineInput = document.getElementById('endDate');

        function synchronizeDeadlineMinimum() {
            if (!startDateInput.value) {
                deadlineInput.removeAttribute('min');
                return;
            }

            deadlineInput.min = startDateInput.value;

            if (deadlineInput.value && deadlineInput.value < startDateInput.value) {
                deadlineInput.setCustomValidity('Deadline cannot be earlier than the start date.');
            } else {
                deadlineInput.setCustomValidity('');
            }
        }

        startDateInput.addEventListener('change', synchronizeDeadlineMinimum);
        deadlineInput.addEventListener('change', synchronizeDeadlineMinimum);
        synchronizeDeadlineMinimum();
    </script>

</body>

</html>