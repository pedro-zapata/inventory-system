<?php

namespace App\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\InventoryService;
use App\Core\Session;
use Exception;

class InventoryController
{
    private InventoryService $inventoryService;

    public function __construct()
    {
        $this->inventoryService = new InventoryService();
    }

    public function index(): void
    {
        $movements = InventoryMovement::all();
        require __DIR__ . '/../Views/inventory/index.php';
    }

    public function create(): void
    {
        $products = Product::all();
        $errors = [];
        require __DIR__ . '/../Views/inventory/form.php';
    }

    public function store(): void
    {
        $productId = (int) ($_POST['product_id'] ?? 0);
        $type = $_POST['movement_type'] ?? '';
        $quantity = (int) ($_POST['quantity'] ?? 0);
        $reason = trim($_POST['reason'] ?? '') ?: null;

        $errors = $this->validate($productId, $type, $quantity);

        if (!empty($errors)) {
            $products = Product::all();
            require __DIR__ . '/../Views/inventory/form.php';
            return;
        }

        try {
            $userId = Session::get('user_id');
            $this->inventoryService->registerMovement($productId, $userId, $type, $quantity, $reason);
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
            $products = Product::all();
            require __DIR__ . '/../Views/inventory/form.php';
            return;
        }

        header('Location: ' . BASE_URL . '/public/inventory.php');
        exit;
    }

    private function validate(int $productId, string $type, int $quantity): array
    {
        $errors = [];

        if ($productId <= 0) {
            $errors[] = 'Debes seleccionar un producto.';
        }

        if (!in_array($type, ['IN', 'OUT'], true)) {
            $errors[] = 'Debes seleccionar un tipo de movimiento válido.';
        }

        if ($quantity <= 0) {
            $errors[] = 'La cantidad debe ser mayor a cero.';
        }

        return $errors;
    }
}