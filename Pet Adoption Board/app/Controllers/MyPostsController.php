<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pet;
use PDOException;

class MyPostsController extends Controller
{
    private Pet $pet;

    public function __construct() { $this->pet = new Pet(); }

    // /myposts  and  /myposts?q=cat
    public function index($id = null)
    {
        try {
            $q = trim($_GET["q"] ?? "");
            $this->render("myposts/index", [
                "title" => "My Posts",
                "pets"  => $this->pet->all($q),
                "q"     => $q,
            ]);
        } catch (PDOException $e) {
            $this->error("Cannot load posts: " . $e->getMessage());
        }
    }

    public function create($id = null)
    {
        try {
            if (isset($_POST["name"])) {
                $this->pet->save($this->petFromForm(), $this->imagesFromForm());
                $this->redirect("/myposts");
            }
            $this->render("myposts/create", ["title" => "Add a new pet"]);
        } catch (PDOException $e) {
            $this->error("Error adding pet: " . $e->getMessage());
        }
    }

    public function edit($id = null)
    {
        try {
            if (isset($_POST["name"])) {
                $this->pet->save($this->petFromForm(), $this->imagesFromForm());
                $this->redirect("/myposts");
            }
            $pet = $this->pet->find($id);
            if (!$pet) {
                $this->error("Pet not found");
                return;
            }
            $this->render("myposts/edit", [
                "title"  => "Edit pet",
                "pet"    => $pet,
                "images" => $this->pet->images($id),
            ]);
        } catch (PDOException $e) {
            $this->error("Error editing pet: " . $e->getMessage());
        }
    }

    public function delete($id = null)
    {
        try {
            $this->pet->delete($_POST["id"]);
            $this->redirect("/myposts");
        } catch (PDOException $e) {
            $this->error("Cannot delete: " . $e->getMessage());
        }
    }

    private function petFromForm()
    {
        return [
            "id"      => $_POST["id"] ?? "",
            "name"    => $_POST["name"],
            "type"    => $_POST["type"] ?? "",
            "age"     => $_POST["age"] ?? "",
            "gender"  => $_POST["gender"] ?? "",
            "email"   => $_POST["email"] ?? "",
            "address" => $_POST["address"] ?? "",
            "story"   => $_POST["story"] ?? "",
        ];
    }

    private function usersFromForm() {
        return [
            "full_name" => $_POST["full_name"],
            "email" => $_POST["email"] ?? "",
            "address" => $_POST["address"] ?? "",
        ];
    }


    private function imagesFromForm() {
        return array_values(array_filter(array_map("trim", $_POST["images"] ?? [])));
    }
}
