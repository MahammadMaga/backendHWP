<?php
class Status {
    private int $idStatus;
    private string $status;

    public function __construct(int $idStatus, string $status) {
        $this->setIDstatus($idStatus);
        $this->setStatus($status);
    }

    public function getIDstatus(): int {
        return $this->idStatus;
    }

    public function setIDstatus(int $idStatus): void {
        if ($idStatus <= 0) {
            throw new InvalidArgumentException("Status ID must be positive.");
        }

        $this->idStatus = $idStatus;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function setStatus(string $status): void {
        $status = trim($status);

        if ($status === '') {
            throw new InvalidArgumentException("Status cannot be blank.");
        }

        if (strlen($status) > 50) {
            throw new InvalidArgumentException("Status cannot exceed 50 characters.");
        }

        $this->status = $status;
    }

    public static function getAll(PDO $pdo) : array {
        $stmt = $pdo->query("SELECT * FROM STATUSES");

        $rows = $stmt->fetchAll();

        $statuses = [];

        foreach($rows as $row) {
            $statuses[] = new Status(
                $row['idStatus'],
                $row['status']
            );
        }

        return $statuses;
    }
}
?>