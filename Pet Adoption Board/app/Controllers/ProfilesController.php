<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pet;
use MailService;
use PDO;
use PDOException; // Added ext-pdo in composer.json

require_once __DIR__ . '/../Services/PHPMailer.php';
require_once __DIR__ . '/../Services/MailService.php';

class ProfilesController extends Controller {
    private Pet $pet;

    // Added PDO database

    public function __construct() { $this->pet = new Pet(); }

    // /profiles  and  /profiles?q=cat
    public function index() {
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
    // /profiles/show/3
    public function show($id = null) {
        try {
            $pet = $this->pet->findWithOwner($id);
            if (!$pet) {
                $this->error("Pet not found");
                return;
            }
            $near = $this->pet->neighbours($id);
            $this->renderView("profiles/show", [
                "title"  => $pet["name"],
                "pet"    => $pet,
                "type"   => $pet["species_name"] ?? "",
                "images" => $this->pet->images($id),
                "prevId" => $near["prev"],
                "nextId" => $near["next"],
            ]);

        } catch (PDOException $e) {
            $this->error("Cannot load this pet: " . $e->getMessage());
        }
    }

    // POST /profiles/adopt/3
    public function adopt($id = 0) {
        $id = (int)$id;
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("/profiles/show/$id");
        }

        try {
            $pet = $this->pet->findWithOwner($id);
            if (!$pet) {
                $this->error("Pet not found");
                return;
            }

            $error = (new MailService())->sendAdoption($pet);   // '' means success

            $_SESSION['alert'] = $error === ''
                ? ['type' => 'success', 'msg' => 'Email sent to ' . $pet['email']]
                : ['type' => 'danger',  'msg' => 'Failed: ' . $error];

            $this->redirect("/profiles/show/$id");
        } catch (PDOException $e) {
            $this->error("Cannot send the adoption request: " . $e->getMessage());
        }
    }

}
