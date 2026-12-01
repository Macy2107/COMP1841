<?php
namespace App\Core;

use App\Controllers\HomeController;
use App\Controllers\MyPostsController;
use App\Controllers\ProfilesController;
use App\Models\Pet;
use MailService;

class App {
    public function run() {
        // 1. Get the path: from ?url=... if present, otherwise from the real address
        $url = $_GET["url"] ?? rawurldecode(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH));

        // 2. Keep only what comes after "public/", e.g. "myposts/edit/3"
        $url = preg_replace('#^.*public/?#', '', $url);
        $url = preg_replace('#^index\.php/?#', '', trim($url, "/"));
        $url = trim($url, "/");
        if ($url === "") {
            $url = "home";
        }

        // 3. Split into pieces: ["myposts", "edit", "3"]
        $parts = explode("/", $url);

        // 4. Piece 1 = controller, piece 2 = method, piece 3 = id
        $page   = $parts[0];
        $method = $parts[1] ?? "index";
        $id     = $parts[2] ?? null;

        // 5. Match the page name to a controller class
        if ($page === "home") {
            $controller = new HomeController();
        } elseif ($page === "myposts") {
            $controller = new MyPostsController();
        } elseif ($page === "profiles") {
            $controller = new ProfilesController();
        } else {
            echo "Page not found: " . htmlspecialchars($page);
            return;
        }

        // 6. Run the method if it exists
        if (method_exists($controller, $method)) {
            $controller->$method($id);
        } else {
            echo "Method not found: " . htmlspecialchars($method);
            var_dump($id, $_SERVER['REQUEST_METHOD'], $_POST);
            exit;
        }
    }


    public function adopt($id = 0) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $pet = (new Pet())->findWithOwner((int)$id);

        if (!$pet) {
            header('Location: /profiles');
            exit;
        }

        $error = (new MailService())->sendAdoption($pet);

        // Alert when click to the Adopt button and send email
        if ($error === '') {
            $_SESSION['alert'] = ['type' => 'success', 'msg' => 'Email sent to ' . $pet['email']];
        } else {
            $_SESSION['alert'] = ['type' => 'danger', 'msg' => 'Failed: ' . $error];
        }

        header('Location: /profiles/show/' . (int)$id);
        exit;
    }
}