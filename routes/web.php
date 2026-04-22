<?php
// Create router instance
$router = new Router();

// Create controller instance (we'll use it inside closures)
$controller = new WorkSheetController();

// Route for listing worksheets (GET /)
$router->add('GET', '', function() use ($controller) {
    $controller->index();
});

// Route for showing a worksheet (GET /worksheet?id=...)
$router->add('GET', 'worksheet', function() use ($controller) {
    $controller->show();
});

// Route for submitting answers (POST /worksheet?id=...)
$router->add('POST', 'worksheet', function() use ($controller) {
    $controller->show();
});