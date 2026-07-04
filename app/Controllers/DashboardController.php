<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\InventoryMovement;

class DashboardController
{
    public function index(): void
    {
        $totalProducts = Product::countAll();
        $totalCategories = Category::countAll();
        $lowStockProducts = Product::lowStock();
        $movementsToday = InventoryMovement::countToday();
        $recentMovements = InventoryMovement::recent(5);

        require __DIR__ . '/../Views/dashboard/index.php';
    }
}