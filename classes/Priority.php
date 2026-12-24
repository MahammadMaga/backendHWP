<?php
class Priority {
    private int $idPriority;
    private string $priority;

    public function __construct($idPriority, $priority) {
        $this->setIDpriority($idPriority);
        $this->setPriority($priority);
    }

    public function getIDpriority() : int {
        return $this->idPriority;
    }

    public function setIDpriority(int $idPriority) : void {
        if($idPriority <= 0) {
            throw new InvalidArgumentException("Priority ID cannot be non-positive");
        }

        $this->idPriority = $idPriority;
    }

    public function getPriority() : string {
        return $this->priority;
    }

    public function setPriority(string $priority) : void {
        if($priority === '') {
            throw new InvalidArgumentException("priority cannot be blank");
        }

        $this->priority = $priority;
    }

    public static function getAll(PDO $pdo) : array {
        $stmt = $pdo->query("SELECT * FROM PRIORITIES");

        $rows = $stmt->fetchAll();

        $priorities = [];

        foreach($rows as $row) {
            $priorities[] = new Priority(
                $row['idPriority'],
                $row['priority']
            );
        }

        return $priorities;
    }
}
?>