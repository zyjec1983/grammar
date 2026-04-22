<?php
/**
 * Location: grammar\src\core\Controller.php
 */
class Controller
{
    protected function view($view, $data = [])
    {
        extract($data);
        $file = __DIR__ . "/../views/{$view}.php";
        if (file_exists($file)) {
            require $file;
        } else {
            die("View {$view} not found");
        }
    }
}