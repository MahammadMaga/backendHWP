<?php
class Difficulty {
    private int $idDifficulty;
    private string $difficulty;

    public function __construct(int $idDifficulty, string $difficulty) {
        $this->setIDdifficulty($idDifficulty);
        $this->setDifficulty($difficulty);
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

    public function getDifficulty(): string {
        return $this->difficulty;
    }

    public function setDifficulty(string $difficulty): void {
        $difficulty = trim($difficulty);

        if ($difficulty === '') {
            throw new InvalidArgumentException("Difficulty cannot be blank.");
        }

        if (strlen($difficulty) > 50) {
            throw new InvalidArgumentException("Difficulty cannot exceed 50 characters.");
        }

        $this->difficulty = $difficulty;
    }

    public static function getAll(PDO $pdo) : array {
        $stmt = $pdo->query("SELECT * FROM DIFFICULTIES");

        $rows = $stmt->fetchAll();

        $difficulties = [];

        foreach($rows as $row) {
            $difficulties[] = new Difficulty(
                $row['idDifficulty'],
                $row['difficulty']
            );
        }

        return $difficulties;
    }
}
?>