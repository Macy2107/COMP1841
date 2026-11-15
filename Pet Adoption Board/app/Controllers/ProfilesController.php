<?php
namespace App\Controllers;

use App\Core\Controller;

class ProfilesController extends Controller
{
    public function index()
    {
        $this->renderView('profiles/index');
    }
}

?>

