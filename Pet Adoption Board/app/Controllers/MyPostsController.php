<?php
namespace App\Controllers;

use App\Core\Controller;

class MyPostsController extends Controller{
    public function index(){
        $this -> renderView('home/index');
    }
    public function index($id = null) {
        try {
            $this->render("myposts/index", ["title" => "My Posts", "pets" => $this->pet->all()]);
        } catch (PDOException $e) {
            $this->error("Cannot load posts: " . $e->getMessage());
        }
    }

}

?>
