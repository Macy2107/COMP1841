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

    public function edit($id = null)
    {
        try {
            if (isset($_POST["name"])) {
                $this->pet->save($this->petFromForm(), trim($_POST["image"] ?? ""));
                $this->redirect("/myposts");
            }
            $pet = $this->pet->find($id);
            if (!$pet) {
                $this->error("Pet not found");
                return;
            }
            $this->renderView("myposts/edit", [
                "title"   => "Edit pet",
                "pet"     => $pet,
                "image"   => $this->pet->image($id),
                "species" => $this->pet->species(),
                "errors"  => $this->takeFlash('errors', []),
                "old"     => $this->takeFlash('old', []),
            ]);
        } catch (PDOException $e) {
            $this->error("Error editing pet: " . $e->getMessage());
        }
    }

    public function delete($id = null)
    {
        try {
            if (isset($_POST["id"])) {
                $this->pet->delete($_POST["id"]);
            } elseif ($id) {
                $this->pet->delete($id);
            }
            $this->redirect("/myposts");
        } catch (PDOException $e) {
            $this->error("Cannot delete: " . $e->getMessage());
        }
    }

    private function petFromForm()
    {
        return [
            "id"        => $_POST["id"] ?? "",
            "name"      => $_POST["name"] ?? "",
            "species_id"=> $_POST["species_id"] ?? $_POST["type"] ?? 1,
            "age"       => $_POST["age"] ?? "",
            "gender"    => $_POST["gender"] ?? "",
            "email"     => $_POST["email"] ?? "",
            "address"   => $_POST["address"] ?? "",
            "story"     => $_POST["story"] ?? "",
            "status"    => $_POST["status"] ?? "available",
        ];
    }
}
