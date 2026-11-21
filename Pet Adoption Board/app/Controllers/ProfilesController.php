<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pet;
use PDO;
use PDOException; // Added ext-pdo in composer.json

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

    // app/Controllers/ProfilesController.php
    public function sendMail() {
        $pet = (new Pet())->findWithOwner($_POST['pet_id']);
        $body = "From: {$_POST['sender_name']} ({$_POST['sender_email']})\n\n{$_POST['message']}";

        try {
            (new MailService())->send(
                $pet['owner_email'], $pet['full_name'],
                $_POST['sender_name'], $_POST['sender_email'],
                "Adoption enquiry for {$pet['name']}", $body
            );
            $_SESSION['alert'] = 'Email sent!';
        } catch (Exception $e) {
            $_SESSION['alert'] = 'Could not send email.';
        }
        header('Location: /profiles/show/' . $pet['id']);
        exit;
    }

    // URL: /profiles/donate  ->  ProfilesController::donate()
    public function donate()
    {
        $this->view('profiles/donate', [
            // data for the form, e.g. species list
        ]);
    }
}
