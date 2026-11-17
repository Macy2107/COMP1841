<?php
namespace App\Core;

class Controller
{
    //Render a view inside the main layout.
    protected function renderView($view, $data = [])
    {
        $viewPath = __DIR__ . "/../Views/$view.php";

        // Check whether the requested view exists
        if (!file_exists($viewPath)) {
            $this->error("View not found: " . $view);
            return;
        }

        // Make data variables available to the view
        extract($data);

        // Capture view output
        ob_start();
        include $viewPath;
        $output = ob_get_clean();

        // Load main layout
        include __DIR__ . "/../Views/layout/main.php";
    }

    //Short name used by MyPostsController.
    protected function render($view, $data = [])
    {
        $this->renderView($view, $data);
    }

    //Redirect to another page.
    protected function redirect($path)
    {
        header(
            "Location: " .
            str_replace(" ", "%20", BASE_URL) . $path
        );
        exit;
    }

    //Display an error message.
    protected function error($message)
    {
        $viewPath = __DIR__ . "/../Views/partials/alert.php";

        if (!file_exists($viewPath)) {
            echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            return;
        }

        $title = "Error";

        ob_start();
        include $viewPath;
        $output = ob_get_clean();

        include __DIR__ . "/../Views/layout/main.php";
    }

    //Store a flash message in the session.
    protected function flash($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    //Retrieve and remove a flash message.
    protected function takeFlash($key, $default = null)
    {
        $value = $_SESSION[$key] ?? $default;

        unset($_SESSION[$key]);

        return $value;
    }
}
