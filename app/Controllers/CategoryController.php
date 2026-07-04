<?php

namespace App\Controllers;

use App\Models\Category;

class CategoryController
{
    public function index(): void
    {
        $categories = Category::all();
        require __DIR__ . '/../Views/categories/index.php';
    }

    public function create(): void
    {
        $errors = [];
        require __DIR__ . '/../Views/categories/form.php';
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '') ?: null;
        $errors = $this->validate($name);

        if (!empty($errors)) {
            require __DIR__ . '/../Views/categories/form.php';
            return;
        }

        Category::create($name, $description);
        header('Location: ' . BASE_URL . '/public/categories.php');
        exit;
    }

    public function edit(int $id): void
    {
        $category = Category::find($id);

        if (!$category) {
            header('Location: ' . BASE_URL . '/public/categories.php');
            exit;
        }

        $errors = [];
        require __DIR__ . '/../Views/categories/form.php';
    }

    public function update(int $id): void
    {
        $category = Category::find($id);

        if (!$category) {
            header('Location: ' . BASE_URL . '/public/categories.php');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '') ?: null;
        $errors = $this->validate($name, $id);

        if (!empty($errors)) {
            $category = ['id' => $id, 'name' => $name, 'description' => $description];
            require __DIR__ . '/../Views/categories/form.php';
            return;
        }

        Category::update($id, $name, $description);
        header('Location: ' . BASE_URL . '/public/categories.php');
        exit;
    }

    public function destroy(int $id): void
    {
        if (Category::hasProducts($id)) {
            $_SESSION['flash_error'] = 'No se puede eliminar una categoría con productos asociados.';
        } else {
            Category::delete($id);
        }

        header('Location: ' . BASE_URL . '/public/categories.php');
        exit;
    }

    private function validate(string $name, ?int $excludeId = null): array
    {
        $errors = [];

        if ($name === '') {
            $errors[] = 'El nombre de la categoría es obligatorio.';
        } elseif (Category::existsByName($name, $excludeId)) {
            $errors[] = 'Ya existe una categoría con ese nombre.';
        }

        return $errors;
    }
}