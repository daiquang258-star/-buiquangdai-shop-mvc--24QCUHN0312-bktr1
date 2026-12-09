<?php
require_once __DIR__ . '/../config/database.php';

class Category
{
    public static function all(): array
    {
        $stmt = Database::connect()->query('SELECT id, name FROM categories ORDER BY name');
        return $stmt->fetchAll();
    }

    public static function exists(int $id): bool
    {
        $stmt = Database::connect()->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
