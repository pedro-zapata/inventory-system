<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class InventoryMovement
{
    public static function all(): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query(
            'SELECT m.*, p.name AS product_name, p.sku, u.full_name AS user_name
             FROM inventory_movements m
             INNER JOIN products p ON p.id = m.product_id
             INNER JOIN users u ON u.id = m.user_id
             ORDER BY m.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Inserta el movimiento y actualiza el stock del producto dentro de la misma
     * conexión PDO que ya tiene una transacción abierta (ver InventoryService).
     */
    public static function insert(PDO $pdo, array $data): void
    {
        $stmt = $pdo->prepare(
            'INSERT INTO inventory_movements (product_id, user_id, movement_type, quantity, reason)
             VALUES (:product_id, :user_id, :movement_type, :quantity, :reason)'
        );
        $stmt->execute($data);
    }

    public static function adjustStock(PDO $pdo, int $productId, int $quantity, string $type): void
    {
        $operator = $type === 'IN' ? '+' : '-';

        $stmt = $pdo->prepare(
            "UPDATE products SET stock_quantity = stock_quantity {$operator} :quantity WHERE id = :product_id"
        );
        $stmt->execute(['quantity' => $quantity, 'product_id' => $productId]);
    }

    public static function countToday(): int
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query(
            "SELECT COUNT(*) FROM inventory_movements WHERE DATE(created_at) = CURDATE()"
        );
        return (int) $stmt->fetchColumn();
    }

    public static function recent(int $limit = 5): array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare(
            'SELECT m.*, p.name AS product_name, p.sku, u.full_name AS user_name
            FROM inventory_movements m
            INNER JOIN products p ON p.id = m.product_id
            INNER JOIN users u ON u.id = m.user_id
            ORDER BY m.created_at DESC
            LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

}