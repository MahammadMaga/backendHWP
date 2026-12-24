<?php

include __DIR__ . '/includes/security.php';
include __DIR__ . '/config/database.php';
include 'classes/Task.php';

// Get filter and sorting parameters
$search = trim($_GET['search'] ?? '');

$statusFilter = filter_var($_GET['status'] ?? null, FILTER_VALIDATE_INT);
$priorityFilter = filter_var($_GET['priority'] ?? null, FILTER_VALIDATE_INT);
$difficultyFilter = filter_var($_GET['difficulty'] ?? null, FILTER_VALIDATE_INT);

$sort = $_GET['sort'] ?? 'id';
$order = strtolower($_GET['order'] ?? 'asc');

// Get dropdown options
$statuses = $pdo->query("SELECT * FROM STATUSES")->fetchAll();
$priorities = $pdo->query("SELECT * FROM PRIORITIES")->fetchAll();
$difficulties = $pdo->query("SELECT * FROM DIFFICULTIES")->fetchAll();

// Get all tasks
$allTasks = Task::getAll($pdo);

// Statistics based on ALL tasks
$totalTasks = count($allTasks);
$completedTasks = 0;
$pendingTasks = 0;

$statusCounts = [];
$priorityCounts = [];

foreach ($statuses as $status) {
    $statusCounts[$status['status']] = 0;
}

foreach ($priorities as $priority) {
    $priorityCounts[$priority['priority']] = 0;
}

foreach ($allTasks as $task) {
    if (isset($statusCounts[$task['status']])) {
        $statusCounts[$task['status']]++;
    }

    if (isset($priorityCounts[$task['priority']])) {
        $priorityCounts[$task['priority']]++;
    }

    if ($task['status'] === 'Completed') {
        $completedTasks++;
    }

    if ($task['status'] === 'Pending') {
        $pendingTasks++;
    }
}

$completionRate = $totalTasks > 0
    ? round(($completedTasks / $totalTasks) * 100, 1)
    : 0;

// Apply search and filters
$tasks = array_filter($allTasks, function ($task) use (
    $search,
    $statusFilter,
    $priorityFilter,
    $difficultyFilter,
    $statuses,
    $priorities,
    $difficulties
) {
    if ($search !== '' && stripos($task['taskName'], $search) === false) {
        return false;
    }

    if ($statusFilter) {
        $statusName = null;

        foreach ($statuses as $status) {
            if ((int)$status['idStatus'] === $statusFilter) {
                $statusName = $status['status'];
                break;
            }
        }

        if ($task['status'] !== $statusName) {
            return false;
        }
    }

    if ($priorityFilter) {
        $priorityName = null;

        foreach ($priorities as $priority) {
            if ((int)$priority['idPriority'] === $priorityFilter) {
                $priorityName = $priority['priority'];
                break;
            }
        }

        if ($task['priority'] !== $priorityName) {
            return false;
        }
    }

    if ($difficultyFilter) {
        $difficultyName = null;

        foreach ($difficulties as $difficulty) {
            if ((int)$difficulty['idDifficulty'] === $difficultyFilter) {
                $difficultyName = $difficulty['difficulty'];
                break;
            }
        }

        if ($task['difficulty'] !== $difficultyName) {
            return false;
        }
    }

    return true;
});

// Sorting
$allowedSorts = [
    'id' => 'idTask',
    'name' => 'taskName',
    'startDate' => 'startDate',
    'endDate' => 'endDate'
];

if (!array_key_exists($sort, $allowedSorts)) {
    $sort = 'id';
}

$order = $order === 'desc' ? 'desc' : 'asc';

usort($tasks, function ($a, $b) use ($sort, $order, $allowedSorts) {
    $column = $allowedSorts[$sort];

    if ($sort === 'id') {
        $result = (int)$a[$column] <=> (int)$b[$column];
    } else {
        $result = strcasecmp(
            (string)($a[$column] ?? ''),
            (string)($b[$column] ?? '')
        );
    }

    return $order === 'asc' ? $result : -$result;
});

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            background-color: #4c90af;
            color: white;
            padding: 1rem;
            border-radius: 10px;
        }

        h2 {
            color: #333;
            text-align: center;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }

        .stat-card {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px hsla(0, 87%, 3%, 0.102);
        }

        .stat-card h3 {
            margin: 0;
            color: #666;
            font-size: 1rem;
        }

        .stat-card p {
            font-size: 2rem;
            font-weight: bold;
            color: #4c90af;
            margin: 15px 0 0;
        }

        .charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }

        .chart-container {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px hsla(0, 87%, 3%, 0.102);
            min-width: 0;
        }

        .chart-container canvas {
            max-height: 300px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }

        .filter-form input,
        .filter-form select,
        .filter-form button {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .filter-form button {
            background-color: #4c90af;
            color: white;
            border: none;
            cursor: pointer;
        }

        .filter-form a {
            margin-top: 0;
        }

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 4px 8px hsla(0, 87%, 3%, 0.102);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #4c90af;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .status-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 5px;
        }

        button.status-btn {
            border: none;
            padding: 5px 10px;
            margin: 3px;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            font-size: 0.9rem;
        }

        button.pending {
            background-color: #ffc107;
            color: black;
        }

        button.in-progress {
            background-color: #0077cc;
        }

        button.completed {
            background-color: #28a745;
        }

        button.cancelled {
            background-color: #dc3545;
        }

        button.active {
            opacity: 0.6;
            cursor: not-allowed;
            border: 2px solid black;
        }

        button.delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 8px;
        }

        a.edit-btn {
            display: inline-block;
            margin: 5px;
            padding: 6px 12px;
            background-color: #4c90af;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: #4c90af;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        a:hover {
            background-color: #367592;
        }

        .status-buttons form {
            display: inline;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .charts {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <h1>Task Dashboard</h1>

    <?php $flash = getFlash(); if ($flash): ?>
        <p role="alert" style="text-align:center; font-weight:bold;"><?= htmlspecialchars($flash['message']) ?></p>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="statistics">

        <div class="stat-card">
            <h3>Total Tasks</h3>
            <p><?= $totalTasks ?></p>
        </div>

        <div class="stat-card">
            <h3>Completed Tasks</h3>
            <p><?= $completedTasks ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending Tasks</h3>
            <p><?= $pendingTasks ?></p>
        </div>

        <div class="stat-card">
            <h3>Completion Rate</h3>
            <p><?= $completionRate ?>%</p>
        </div>

    </div>

    <!-- Charts -->
    <div class="charts">

        <div class="chart-container">
            <h2>Tasks by Status</h2>
            <canvas id="statusChart"></canvas>
        </div>

        <div class="chart-container">
            <h2>Tasks by Priority</h2>
            <canvas id="priorityChart"></canvas>
        </div>

    </div>

    <!-- Search, Filters and Sorting -->
    <form method="GET" action="dashboard.php" class="filter-form">

        <input
            type="text"
            name="search"
            placeholder="Search task name..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <select name="status">
            <option value="">All Statuses</option>

            <?php foreach ($statuses as $status): ?>
                <option
                    value="<?= (int)$status['idStatus'] ?>"
                    <?= $statusFilter == $status['idStatus'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($status['status']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="priority">
            <option value="">All Priorities</option>

            <?php foreach ($priorities as $priority): ?>
                <option
                    value="<?= (int)$priority['idPriority'] ?>"
                    <?= $priorityFilter == $priority['idPriority'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($priority['priority']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="difficulty">
            <option value="">All Difficulties</option>

            <?php foreach ($difficulties as $difficulty): ?>
                <option
                    value="<?= (int)$difficulty['idDifficulty'] ?>"
                    <?= $difficultyFilter == $difficulty['idDifficulty'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($difficulty['difficulty']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="sort">
            <option value="id" <?= $sort === 'id' ? 'selected' : '' ?>>Sort by ID</option>
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Sort by Name</option>
            <option value="startDate" <?= $sort === 'startDate' ? 'selected' : '' ?>>Sort by Start Date</option>
            <option value="endDate" <?= $sort === 'endDate' ? 'selected' : '' ?>>Sort by Deadline</option>
        </select>

        <select name="order">
            <option value="asc" <?= $order === 'asc' ? 'selected' : '' ?>>Ascending</option>
            <option value="desc" <?= $order === 'desc' ? 'selected' : '' ?>>Descending</option>
        </select>

        <button type="submit">Apply</button>
        <a href="dashboard.php">Reset</a>

    </form>

    <!-- Tasks Table -->
    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Task Name</th>
                    <th>Description</th>
                    <th>Start Date</th>
                    <th>Deadline</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Difficulty</th>
                    <th>Category</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($tasks)): ?>

                    <tr>
                        <td colspan="11">No tasks found.</td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($tasks as $task): ?>

                        <tr>
                            <td><?= (int)$task['idTask'] ?></td>
                            <td><?= htmlspecialchars($task['taskName']) ?></td>
                            <td><?= htmlspecialchars($task['taskDescription'] ?? '') ?></td>
                            <td><?= htmlspecialchars($task['startDate']) ?></td>
                            <td><?= htmlspecialchars($task['endDate'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($task['priority']) ?></td>
                            <td><?= htmlspecialchars($task['status']) ?></td>
                            <td><?= htmlspecialchars($task['difficulty']) ?></td>
                            <td><?= htmlspecialchars(implode(', ', $task['categories'])) ?></td>
                            <td><?= htmlspecialchars(implode(', ', $task['tags'])) ?></td>

                            <td>

                                <div class="status-buttons">

                                    <?php foreach ($statuses as $status): ?>
                                        <?php
                                        $statusName = $status['status'];
                                        $statusID = (int)$status['idStatus'];
                                        $isActive = $task['status'] === $statusName;
                                        $className = strtolower(str_replace(' ', '-', $statusName));
                                    ?>

                                        <form action="actions/update_status.php" method="POST">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                                            <input type="hidden" name="idTask" value="<?= (int)$task['idTask'] ?>">
                                            <input type="hidden" name="idStatus" value="<?= $statusID ?>">

                                            <button
                                                type="submit"
                                                class="status-btn <?= $className ?> <?= $isActive ? 'active' : '' ?>"
                                                <?= $isActive ? 'disabled' : '' ?>
                                            >
                                                <?= htmlspecialchars($statusName) ?>
                                            </button>
                                        </form>

                                    <?php endforeach; ?>

                                </div>

                                <a
                                    href="edit_task.php?id=<?= (int)$task['idTask'] ?>"
                                    class="edit-btn"
                                >
                                    Edit
                                </a>

                                <form
                                    action="actions/delete_task.php"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this task?');"
                                >
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                                    <input
                                        type="hidden"
                                        name="idTask"
                                        value="<?= (int)$task['idTask'] ?>"
                                    >

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <div style="text-align:center;">
        <a href="index.php">+ Add New Task</a>
    </div>

    <!-- Chart.js -->
    <script>
        const statusLabels = <?= json_encode(array_keys($statusCounts), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const statusData = <?= json_encode(array_values($statusCounts)) ?>;

        const priorityLabels = <?= json_encode(array_keys($priorityCounts), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const priorityData = <?= json_encode(array_values($priorityCounts)) ?>;

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    label: 'Number of Tasks',
                    data: statusData
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });

        new Chart(document.getElementById('priorityChart'), {
            type: 'bar',
            data: {
                labels: priorityLabels,
                datasets: [{
                    label: 'Number of Tasks',
                    data: priorityData
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>