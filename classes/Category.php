<?php
class Category {
    private int $idCategory;
    private string $category;

    public function __construct(int $idCategory, string $category) {
        $this->setIDcategory($idCategory);
        $this->setCategory($category);
    }

    public function getIDcategory(): int {
        return $this->idCategory;
    }

    public function setIDcategory(int $idCategory): void {
        if ($idCategory <= 0) {
            throw new InvalidArgumentException("Category ID must be positive.");
        }

        $this->idCategory = $idCategory;
    }

    public function getCategory(): string {
        return $this->category;
    }

    public function setCategory(string $category): void {
        $category = trim($category);

        if ($category === '') {
            throw new InvalidArgumentException("Category cannot be blank.");
        }

        if (strlen($category) > 50) {
            throw new InvalidArgumentException("Category cannot exceed 50 characters.");
        }

        $this->category = $category;
    }

    public static function getAll(PDO $pdo) : array {
        $stmt = $pdo->query("SELECT * FROM CATEGORIES");

        $rows = $stmt->fetchAll();

        $categories = [];

        foreach($rows as $row) {
            $categories[] = new Category(
                $row['idCategory'],
                $row['category']
            );
        }

        return $categories;
    }
}
?>