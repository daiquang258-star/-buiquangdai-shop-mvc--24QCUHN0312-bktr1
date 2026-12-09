<?php
require_once __DIR__ . '/../config/database.php';

class Product
{
    // Yêu cầu 3 + 4: JOIN products với categories, có thể lọc theo danh mục
    public static function all(?int $categoryId = null): array
    {
        $sql = 'SELECT p.id, p.name, p.price, p.quantity, c.name AS category_name
                FROM products p
                JOIN categories c ON p.category_id = c.id';
        $params = [];

        if ($categoryId) {
            $sql .= ' WHERE p.category_id = :cid';
            $params['cid'] = $categoryId;
        }
        $sql .= ' ORDER BY p.id DESC';

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Yêu cầu 2: lưu sản phẩm bằng PDO
    public static function create(string $name, float $price, int $quantity, int $categoryId): bool
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO products (name, price, quantity, category_id)
             VALUES (:name, :price, :quantity, :category_id)'
        );
        return $stmt->execute([
            'name'        => $name,
            'price'       => $price,
            'quantity'    => $quantity,
            'category_id' => $categoryId,
        ]);
    }

    // Yêu cầu 5: xóa sản phẩm
    public static function delete(int $id): bool
    {
        $stmt = Database::connect()->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
