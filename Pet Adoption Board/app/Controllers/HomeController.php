<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pet;
use PDOException;

class HomeController extends Controller {
    // Home page: banner with Lucy, and the pets waiting for a home
    public function index() {
        try {
            $pets = new Pet();

            $this->renderView('home/index', [
                'title'          => 'Home',
                'availableCount' => $pets->countAvailable(),
                'waiting'        => $pets->waiting(3),
            ]);
        } catch (PDOException $e) {
            $this->error("Cannot load the home page: " . $e->getMessage());
        }
    }

    public function donate() {
        $this->renderView('donate/index', ['title' => 'Donate']);
    }
}
