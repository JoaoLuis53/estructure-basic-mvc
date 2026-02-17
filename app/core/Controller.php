<?php
class Controller
{
    protected function view($view, $viewData = [])
    {
        extract($viewData);

        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            require_once('../views/error/error.php');
        }

        require_once $viewFile;
    }
}