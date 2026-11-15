<?php
namespace App\Controllers;

use App\Core\Controller;

class MyPostsController extends Controller{
    public function index(){
        $this -> renderView('home/index');
    }
}

?>
