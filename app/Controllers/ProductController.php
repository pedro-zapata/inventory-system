<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController
{
    public function index(): void
    {
        $products = Product::all();
        require __DIR__ . '/../Views/products/index.php';
    }

    public function create(): void
    {
        $categories = Category::all();
        $errors = [];
        require __DIR__ . '/../Views/products/form.php';
    }

    public function store(): void
    {
        $data = $this->collectInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $categories = Category::all();
            require __DIR__ . '/../Views/products/form.php';
            return;
        }

        // stock_quantity solo se define en la creación; después se maneja por movimientos.
        $data['stock_quantity'] = 0;
        Product::create($data);

        header('Location: ' . BASE_URL . '/public/products.php');
        exit;
    }

    public function edit(int $id): void
    {
        $product = Product::find($id);

        if (!$product) {
            header('Location: ' . BASE_URL . '/public/products.php');
            exit;
        }

        $categories = Category::all();
        $errors = [];
        require __DIR__ . '/../Views/products/form.php';
    }

    public function update(int $id): void
    {
        $existing = Product::find($id);

        if (!$existing) {
            header('Location: ' . BASE_URL . '/public/products.php');
            exit;
        }

        $data = $this->collectInput();
        $errors = $this->validate($data, $id);

        if (!empty($errors)) {
            $categories = Category::all();
            $product = array_merge(['id' => $id], $data);
            require __DIR__ . '/../Views/products/form.php';
            return;
        }

        Product::update($id, $data);

        header('Location: ' . BASE_URL . '/public/products.php');
        exit;
    }

    public function destroy(int $id): void
    {
        if (Product::hasMovements($id)) {
            $_SESSION['flash_error'] = 'No se puede eliminar un producto con movimientos de inventario registrados.';
        } else {
            Product::delete($id);
        }

        header('Location: ' . BASE_URL . '/public/products.php');
        exit;
    }

    private function collectInput(): array
    {
        return [
            'sku' => trim($_POST['sku'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '') ?: null,
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'unit_price' => (float) ($_POST['unit_price'] ?? 0),
            'minimum_stock' => (int) ($_POST['minimum_stock'] ?? 5),
        ];
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        if ($data['sku'] === '') {
            $errors[] = 'El SKU es obligatorio.';
        } elseif (Product::existsBySku($data['sku'], $excludeId)) {
            $errors[] = 'Ya existe un producto con ese SKU.';
        }

        if ($data['name'] === '') {
            $errors[] = 'El nombre del producto es obligatorio.';
        }

        if ($data['category_id'] <= 0) {
            $errors[] = 'Debes seleccionar una categoría.';
        }

        if ($data['unit_price'] < 0) {
            $errors[] = 'El precio unitario no puede ser negativo.';
        }

        if ($data['minimum_stock'] < 0) {
            $errors[] = 'El stock mínimo no puede ser negativo.';
        }

        return $errors;
    }
}