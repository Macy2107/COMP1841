<?php
namespace App\Models;

use App\Core\Database;

class Pet
{
    private Database $db;

    public function __construct() { $this->db = new Database(); }

    // Pet columns, species name + first image
    private function baseSelect()
    {
        return "SELECT pets.*, species.species_type,
                       (SELECT file_path FROM pet_images
                        WHERE pet_images.pet_id = pets.id
                        ORDER BY pet_images.id LIMIT 1) AS file_path
                FROM pets
                JOIN species ON species.species_id = pets.species_id";
    }

    public function all()
    {
        return $this->db->query($this->baseSelect() . " ORDER BY pets.id DESC")->fetchAll();
    }

    public function countAvailable()
    {
        return $this->db->query("SELECT COUNT(*) FROM pets WHERE status = 'available'")->fetchColumn();
    }

    public function latestAdopted()
    {
        return $this->db->query(
            $this->baseSelect() . " WHERE pets.status = 'adopted' ORDER BY pets.id DESC LIMIT 1"
        )->fetch();
    }

    public function waiting($limit = 3)
    {
        $limit = (int)$limit;
        return $this->db->query(
            $this->baseSelect() . " WHERE pets.status = 'available' ORDER BY pets.id DESC LIMIT $limit"
        )->fetchAll();
    }

    public function find($id)
    {
        return $this->db->find("pets", "id", $id)[0] ?? null;
    }

    public function species()
    {
        return $this->db->query("SELECT * FROM species")->fetchAll();
    }

    public function image($petId)
    {
        return $this->db->find("pet_images", "pet_id", $petId)[0] ?? null;
    }

    public function save($values, $imagePath)
    {
        $petId = $this->db->save("pets", "id", $values);
        $image = $this->image($petId);

        $this->db->save("pet_images", "id", [
            "id"        => $image["id"] ?? "",
            "pet_id"    => $petId,
            "file_path" => $imagePath,
        ]);
        return $petId;
    }

    public function delete($id)
    {
        $this->db->delete("pet_images", "pet_id", $id);
        $this->db->delete("pets", "id", $id);
    }
}
