<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Product;
use App\Models\InventoryMovement;
use Exception;

class InventoryService
{
    /**
     * Registra un movimiento de inventario (entrada o salida) de forma atómica.
     * Si cualquier paso falla, se revierte todo el movimiento.
     *
     * @throws Exception si la operación no puede completarse (ej. stock insuficiente)
     */
    public function registerMovement(int $productId, int $userId, string $type, int $quantity, ?string $reason): void
    {
        $pdo = Database::getInstance()->getConnection();

        $product = Product::find($productId);

        if (!$product) {
            throw new Exception('El producto seleccionado no existe.');
        }

        if ($type === 'OUT' && $quantity > $product['stock_quantity']) {
            throw new Exception(
                "Stock insuficiente. Disponible: {$product['stock_quantity']}, solicitado: {$quantity}."
            );
        }

        $pdo->beginTransaction();

        try {
            InventoryMovement::insert($pdo, [
                'product_id' => $productId,
                'user_id' => $userId,
                'movement_type' => $type,
                'quantity' => $quantity,
                'reason' => $reason,
            ]);

            InventoryMovement::adjustStock($pdo, $productId, $quantity, $type);

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw new Exception('No se pudo registrar el movimiento: ' . $e->getMessage());
        }
    }
}