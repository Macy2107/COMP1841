<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller{
    public function index(){
        $this -> renderView('home/index');
    }

    public function donate($id = null)
    {
        $this->renderView('donate/index', ['title' => 'Donate']);
    }
}

?>