<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pet;
use PDOException;

class HomeController extends Controller
{
    // Home page: banner, form + Lucy, and the pets waiting for a home
    public function index($id = null)
    {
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

    public function donate($id = null)
    {
        $this->renderView('donate/index', ['title' => 'Donate']);
    }
}
