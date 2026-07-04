<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Core\Session;
use App\Controllers\DashboardController;

Session::requireAuth();

(new DashboardController())->index();