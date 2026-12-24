<?php
class Tag {
    private int $idTag;
    private string $label;

    public function __construct(int $idTag, string $label) {
        $this->setIDtag($idTag);
        $this->setLabel($label);
    }

    public function getIDtag(): int {
        return $this->idTag;
    }

    public function setIDtag(int $idTag): void {
        if ($idTag <= 0) {
            throw new InvalidArgumentException("Tag ID must be positive.");
        }

        $this->idTag = $idTag;
    }

    public function getLabel(): string {
        return $this->label;
    }

    public function setLabel(string $label): void {
        $label = trim($label);

        if ($label === '') {
            throw new InvalidArgumentException("Tag label cannot be blank.");
        }

        if (strlen($label) > 50) {
            throw new InvalidArgumentException("Tag label cannot exceed 50 characters.");
        }

        $this->label = $label;
    }

    public static function getAll(PDO $pdo) : array {
        $stmt = $pdo->query("SELECT * FROM TAGS");

        $rows = $stmt->fetchAll();

        $tags = [];

        foreach($rows as $row) {
            $tags[] = new Tag(
                $row['idTag'],
                $row['label']
            );
        }

        return $tags;
    }
}
?>