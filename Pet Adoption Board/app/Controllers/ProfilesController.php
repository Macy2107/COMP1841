<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pet;
use PDOException;

class ProfilesController extends Controller
{
    private Pet $pet;

    public function __construct() { $this->pet = new Pet(); }

    // /profiles  and  /profiles?q=cat
    public function index($id = null)
    {
        try {
            $q = trim($_GET["q"] ?? "");
            $this->renderView("profiles/index", [
                "title" => "Pet profiles",
                "pets"  => $this->pet->all($q),
                "q"     => $q,
            ]);
        } catch (PDOException $e) {
            $this->error("Cannot load profiles: " . $e->getMessage());
        }
    }

    // /profiles/show/3
    public function show($id = null)
    {
        try {
            $pet = $this->pet->find($id);
            if (!$pet) {
                $this->error("Pet not found");
                return;
            }
            $near = $this->pet->neighbours($id);
            $this->renderView("profiles/show", [
                "title"  => $pet["name"],
                "pet"    => $pet,
                "images" => $this->pet->images($id),
                "prevId" => $near["prev"],
                "nextId" => $near["next"],
            ]);
        } catch (PDOException $e) {
            $this->error("Cannot load this pet: " . $e->getMessage());
        }
    }

    // POST /profiles/adopt : mark the pet as adopted
    public function adopt($id = null)
    {
        try {
            $petId = $_POST["id"] ?? $id;
            if ($petId) {
                $this->pet->setStatus($petId, "adopted");
            }
            $this->redirect("/profiles/show/" . (int)$petId);
        } catch (PDOException $e) {
            $this->error("Cannot adopt: " . $e->getMessage());
        }
    }
}
