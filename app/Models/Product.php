<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Product
{
    public static function all(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query(
            'SELECT p.*, c.name AS category_name
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             ORDER BY p.name ASC'
        );
        return $stmt->fetchAll();
    }

    public static function find(int $id): array|false
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function existsBySku(string $sku, ?int $excludeId = null): bool
    {
        $pdo = Database::getInstance()->getConnection();

        $sql = 'SELECT id FROM products WHERE sku = :sku';
        $params = ['sku' => $sku];

        if ($excludeId !== null) {
            $sql .= ' AND id != :excludeId';
            $params['excludeId'] = $excludeId;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function create(array $data): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO products (sku, name, description, category_id, unit_price, stock_quantity, minimum_stock)
             VALUES (:sku, :name, :description, :category_id, :unit_price, :stock_quantity, :minimum_stock)'
        );
        $stmt->execute($data);
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'UPDATE products SET
                sku = :sku,
                name = :name,
                description = :description,
                category_id = :category_id,
                unit_price = :unit_price,
                minimum_stock = :minimum_stock
             WHERE id = :id'
        );
        $data['id'] = $id;
        $stmt->execute($data);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function hasMovements(int $id): bool
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare('SELECT id FROM inventory_movements WHERE product_id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetch();
    }


    public static function countAll(): int
    {
        $pdo = Database::getInstance()->getConnection();
        return (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    }

    public static function lowStock(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query(
            'SELECT p.*, c.name AS category_name
            FROM products p
            INNER JOIN categories c ON c.id = p.category_id
            WHERE p.stock_quantity <= p.minimum_stock
            ORDER BY p.stock_quantity ASC'
        );
        return $stmt->fetchAll();
    }

}