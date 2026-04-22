<?php
session_start();

// Load configuration
require_once __DIR__ . '/../config/app.php';

// Manual includes of core classes (no autoloader, explicit requires)
require_once __DIR__ . '/../src/core/Router.php';
require_once __DIR__ . '/../src/core/Controller.php';
require_once __DIR__ . '/../src/controllers/WorkSheetController.php';
require_once __DIR__ . '/../src/models/WorksheetModel.php';

// Load routes
require_once __DIR__ . '/../routes/web.php';

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI']);