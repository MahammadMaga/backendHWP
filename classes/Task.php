<?php
class Task {
    private ?int $idTask = null;
    private string $taskName;
    private ?string $taskDescription = null;
    private string $startDate;
    private ?string $endDate = null;
    private int $idUser;
    private int $idStatus;
    private int $idDifficulty;
    private int $idPriority;

    private array $categoryIDs = [];
    private array $tagIDs = [];

    public function __construct(
        string $taskName,
        ?string $taskDescription,
        string $startDate,
        ?string $endDate,
        int $idUser,
        int $idStatus,
        int $idDifficulty,
        int $idPriority
    ) {
        $this->setTaskName($taskName);
        $this->setTaskDescription($taskDescription);
        $this->setStartDate($startDate);
        $this->setEndDate($endDate);
        $this->setIDuser($idUser);
        $this->setIDstatus($idStatus);
        $this->setIDdifficulty($idDifficulty);
        $this->setIDpriority($idPriority);
    }

    public function getTaskName() : string {
        return $this->taskName;
    }

    public function setTaskName(string $taskName): void
    {
        $taskName = trim($taskName);

        if ($taskName === '') {
            throw new InvalidArgumentException("Task name cannot be empty.");
        }

        if (strlen($taskName) > 50) {
            throw new InvalidArgumentException("Task name cannot exceed 50 characters.");
        }

        $this->taskName = $taskName;
    }

    public function getTaskDescription() : ?string {
        return $this->taskDescription;
    }

    public function setTaskDescription(?string $taskDescription) : void {
        $this->taskDescription = $taskDescription !== null ? trim($taskDescription) : null;
    }

    public function getStartDate() : string {
        return $this->startDate;
    }

    public function setStartDate(string $startDate) : void {
        $date = DateTime::createFromFormat('!Y-m-d', $startDate);

        if (!$date || $date->format('Y-m-d') !== $startDate) {
            throw new InvalidArgumentException("Invalid Start date.");
        }

        $this->startDate = $startDate;
    }

    public function getEndDate() : ?string {
        return $this->endDate;
    }

    public function setEndDate(?string $endDate) : void {
        if ($endDate === null || trim($endDate) === '') {
            $this->endDate = null;
            return;
        }

        $date = DateTime::createFromFormat('!Y-m-d', $endDate);

        if (!$date || $date->format('Y-m-d') !== $endDate) {
            throw new InvalidArgumentException("Invalid End date.");
        }

        if ($endDate < $this->startDate) {
            throw new InvalidArgumentException("Deadline cannot be earlier than the start date.");
        }

        $this->endDate = $endDate;
    }

    public function getIDuser() : int {
        return $this->idUser;
    }

    public function setIDuser(int $idUser) : void {
        if($idUser <= 0) {
            throw new InvalidArgumentException("User ID cannot be non-positive");
        }

        $this->idUser = $idUser;
    }

    public function getIDstatus() : int {
        return $this->idStatus;
    }

    public function setIDstatus(int $idStatus) : void {
        if ($idStatus <= 0) {
            throw new InvalidArgumentException("Status ID must be positive.");
        }

        $this->idStatus = $idStatus;
    }

    public function getIDdifficulty(): int {
        return $this->idDifficulty;
    }

    public function setIDdifficulty(int $idDifficulty): void {
        if ($idDifficulty <= 0) {
            throw new InvalidArgumentException("Difficulty ID must be positive.");
        }

        $this->idDifficulty = $idDifficulty;
    }

    public function getIDpriority(): int {
        return $this->idPriority;
    }

    public function setIDpriority(int $idPriority): void {
        if ($idPriority <= 0) {
            throw new InvalidArgumentException("Priority ID must be positive.");
        }

        $this->idPriority = $idPriority;
    }

    public function getIDtask() : ?int {
        return $this->idTask;
    }

    public function getCategoryIDs() : array {
        return $this->categoryIDs;
    }

    public function setCategoryIDs(array $categoryIDs) : void {
        foreach($categoryIDs as $id) {
            if (!is_int($id) || $id <= 0) {
                throw new InvalidArgumentException("Invalid category ID.");
            }
        }

        $this->categoryIDs = $categoryIDs;
    }

    public function getTagIDs() : array {
        return $this->tagIDs;
    }

    public function setTagIDs(array $tagIDs) : void {
        foreach($tagIDs as $id) {
            if (!is_int($id) || $id <= 0) {
                throw new InvalidArgumentException("Invalid tag ID");
            }
        }

        $this->tagIDs = $tagIDs;
    }

    public function create(PDO $pdo) : bool {
        $sql = 'INSERT INTO TASKS (
            taskName,
            taskDescription,
            startDate,
            endDate,
            idUser,
            idStatus,
            idDifficulty,
            idPriority
        )
        VALUES (
            :taskName,
            :taskDescription,
            :startDate,
            :endDate,
            :idUser,
            :idStatus,
            :idDifficulty,
            :idPriority
        )';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':taskName' => $this->taskName,
            ':taskDescription' => $this->taskDescription,
            ':startDate' => $this->startDate,
            ':endDate' => $this->endDate,
            ':idUser' => $this->idUser,
            ':idStatus' => $this->idStatus,
            ':idDifficulty' => $this->idDifficulty,
            ':idPriority' => $this->idPriority
        ]);

        $this->idTask = (int) $pdo->lastInsertId();

        return true;
    }

    public function addCategories(PDO $pdo) : void {
        if($this->idTask === null) {
            throw new LogicException("Task not created");
        }

        $sql = "INSERT INTO TO_CONTAIN (idTask, idCategory)
                VALUES (:idTask, :idCategory)";

        $stmt = $pdo->prepare($sql);

        foreach ($this->categoryIDs as $categoryID) {
            $stmt->execute([
                ':idTask' => $this->idTask,
                ':idCategory' => $categoryID
            ]);
        }
    }

    public function addTags(PDO $pdo): void {
        if ($this->idTask === null) {
            throw new LogicException("Task not created");
        }

        $sql = "INSERT INTO TO_ASSOCIATE (idTask, idTag, addedDate)
                VALUES (:idTask, :idTag, :addedDate)";

        $stmt = $pdo->prepare($sql);

        foreach ($this->tagIDs as $tagID) {
            $stmt->execute([
                ':idTask' => $this->idTask,
                ':idTag' => $tagID,
                ':addedDate' => date('Y-m-d')
            ]);
        }
    }

    public static function getAll(PDO $pdo): array {
        // 1. Retrieve basic task information
        $sql = "SELECT
                    T.idTask,
                    T.taskName,
                    T.taskDescription,
                    T.startDate,
                    T.endDate,
                    S.status,
                    P.priority,
                    D.difficulty
                FROM TASKS T
                JOIN STATUSES S ON T.idStatus = S.idStatus
                JOIN PRIORITIES P ON T.idPriority = P.idPriority
                JOIN DIFFICULTIES D ON T.idDifficulty = D.idDifficulty";

        $stmt = $pdo->query($sql);
        $tasks = $stmt->fetchAll();

        // 2. Prepare category query
        $categorySQL = "SELECT C.category
                        FROM TO_CONTAIN TC
                        JOIN CATEGORIES C ON TC.idCategory = C.idCategory
                        WHERE TC.idTask = :idTask";

        $categoryStmt = $pdo->prepare($categorySQL);

        // 3. Prepare tag query
        $tagSQL = "SELECT T.label
                FROM TO_ASSOCIATE TA
                JOIN TAGS T ON TA.idTag = T.idTag
                WHERE TA.idTask = :idTask";

        $tagStmt = $pdo->prepare($tagSQL);

        // 4. Attach categories and tags to each task
        foreach ($tasks as &$task) {

            $categoryStmt->execute([
                ':idTask' => $task['idTask']
            ]);

            $task['categories'] = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);

            $tagStmt->execute([
                ':idTask' => $task['idTask']
            ]);

            $task['tags'] = $tagStmt->fetchAll(PDO::FETCH_COLUMN);
        }

        unset($task);

        return $tasks;
    }

    public function setIDtask(int $idTask): void {
        if ($idTask <= 0) {
            throw new InvalidArgumentException("Invalid task ID.");
        }

        $this->idTask = $idTask;
    }

    public function update(PDO $pdo): bool {
        if ($this->idTask === null) {
            throw new LogicException("Task ID is missing.");
        }

        $sql = "UPDATE TASKS SET
                    taskName = :taskName,
                    taskDescription = :taskDescription,
                    startDate = :startDate,
                    endDate = :endDate,
                    idUser = :idUser,
                    idStatus = :idStatus,
                    idDifficulty = :idDifficulty,
                    idPriority = :idPriority
                WHERE idTask = :idTask";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':taskName' => $this->taskName,
            ':taskDescription' => $this->taskDescription,
            ':startDate' => $this->startDate,
            ':endDate' => $this->endDate,
            ':idUser' => $this->idUser,
            ':idStatus' => $this->idStatus,
            ':idDifficulty' => $this->idDifficulty,
            ':idPriority' => $this->idPriority,
            ':idTask' => $this->idTask
        ]);
    }

    public function delete(PDO $pdo): bool {
        if ($this->idTask === null) {
            throw new LogicException("Task ID is missing.");
        }

        try {
            $pdo->beginTransaction();

            // Delete category associations
            $stmt = $pdo->prepare(
                "DELETE FROM TO_CONTAIN WHERE idTask = :idTask"
            );
            $stmt->execute([':idTask' => $this->idTask]);

            // Delete tag associations
            $stmt = $pdo->prepare(
                "DELETE FROM TO_ASSOCIATE WHERE idTask = :idTask"
            );
            $stmt->execute([':idTask' => $this->idTask]);

            // Delete the task
            $stmt = $pdo->prepare(
                "DELETE FROM TASKS WHERE idTask = :idTask"
            );
            $stmt->execute([':idTask' => $this->idTask]);

            $pdo->commit();

            return $stmt->rowCount() > 0;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public function updateStatus(PDO $pdo, int $idStatus): bool {
        if ($this->idTask === null) {
            throw new LogicException("Task ID is missing.");
        }

        if ($idStatus <= 0) {
            throw new InvalidArgumentException("Invalid status ID.");
        }

        $sql = "UPDATE TASKS
                SET idStatus = :idStatus
                WHERE idTask = :idTask";

        $stmt = $pdo->prepare($sql);

        return $stmt->execute([
            ':idStatus' => $idStatus,
            ':idTask' => $this->idTask
        ]);
    }
}
?>