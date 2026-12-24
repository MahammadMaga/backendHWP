<?php

include __DIR__ . '/includes/security.php';
include __DIR__ . '/config/database.php';

include 'classes/Task.php';
include 'classes/Category.php';
include 'classes/Priority.php';
include 'classes/Status.php';
include 'classes/Difficulty.php';
include 'classes/Tag.php';

$categories = Category::getAll($pdo);
$priorities = Priority::getAll($pdo);
$statuses = Status::getAll($pdo);
$difficulties = Difficulty::getAll($pdo);
$tags = Tag::getAll($pdo);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>To-Do List</title>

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
        <h1>To-Do List</h1>
        <?php $flash = getFlash(); if ($flash): ?>
            <p role="alert"><?= htmlspecialchars($flash['message']) ?></p>
        <?php endif; ?>
    </header>

    <main>

        <form action="actions/create_task.php" method="POST" id="taskForm">

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

            <label for="taskName">Task Name</label>

            <input
                type="text"
                id="taskName"
                name="taskName"
                placeholder="Enter task name"
                maxlength="50"
                required
            >

            <label for="taskDescription">Description</label>

            <textarea
                id="taskDescription"
                name="taskDescription"
                placeholder="Enter task description"
            ></textarea>

            <label for="taskStartTime">Start Date</label>

            <input
                type="date"
                id="taskStartTime"
                name="startDate"
                required
            >

            <label for="taskDeadline">Deadline</label>

            <input
                type="date"
                id="taskDeadline"
                name="endDate"
            >

            <label for="priority">Priority</label>

            <select id="priority" name="idPriority" required>

                <option value="">--Select Priority--</option>

                <?php foreach ($priorities as $priority): ?>

                    <option value="<?= $priority->getIDpriority() ?>">
                        <?= htmlspecialchars($priority->getPriority()) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label for="status">Status</label>

            <select id="status" name="idStatus" required>

                <option value="">--Select Status--</option>

                <?php foreach ($statuses as $status): ?>

                    <option value="<?= $status->getIDstatus() ?>">
                        <?= htmlspecialchars($status->getStatus()) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label for="difficulty">Difficulty</label>

            <select id="difficulty" name="idDifficulty" required>

                <option value="">--Select Difficulty--</option>

                <?php foreach ($difficulties as $difficulty): ?>

                    <option value="<?= $difficulty->getIDdifficulty() ?>">
                        <?= htmlspecialchars($difficulty->getDifficulty()) ?>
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
                            value="<?= $category->getIDcategory() ?>"
                        >

                        <?= htmlspecialchars($category->getCategory()) ?>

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
                            value="<?= $tag->getIDtag() ?>"
                        >

                        <?= htmlspecialchars($tag->getLabel()) ?>

                    </label>

                <?php endforeach; ?>

            </div>

            <button type="submit">Save Task</button>

            <a
                href="dashboard.php"
                style="text-align:center; display:block; margin-top:1rem;"
            >
                View All Tasks
            </a>

        </form>

    </main>

    <footer>
        <p>&copy; 2026 Mahammad Javadzade. All rights reserved.</p>
    </footer>

    <script>
        const startDateInput = document.getElementById('taskStartTime');
        const deadlineInput = document.getElementById('taskDeadline');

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