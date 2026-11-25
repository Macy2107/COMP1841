<?php
namespace App\Models;

use App\Core\Database;

class Pet
{
    private Database $db;

    public function __construct() { $this->db = new Database(); }

    // Pet + species name (as "type") + its first image
    private function baseSelect()
    {
        return "SELECT pets.*, species.species_type, species.species_type AS type,
                       (SELECT file_path FROM pet_images
                        WHERE pet_images.pet_id = pets.id
                        ORDER BY pet_images.id LIMIT 1) AS file_path
                FROM pets
                JOIN species ON species.species_id = pets.species_id";
    }

    // All pets, or only the ones matching the search text
    public function all($search = "")
    {
        $sql    = $this->baseSelect();
        $params = [];
        $search = trim($search);

        if ($search !== "") {
            $sql .= " WHERE (pets.name LIKE :q1 OR species.species_type LIKE :q2
                          OR pets.address LIKE :q3 OR pets.story LIKE :q4)";
            $params = ["q1" => "%$search%", "q2" => "%$search%", "q3" => "%$search%", "q4" => "%$search%"];
        }
        return $this->db->query($sql . " ORDER BY pets.id DESC", $params)->fetchAll();
    }

    public function countAvailable()
    {
        return $this->db->query("SELECT COUNT(*) FROM pets WHERE status = 'available'")->fetchColumn();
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
        return $this->db->query(
            "SELECT pets.*, species.species_type AS type
             FROM pets
             JOIN species ON species.species_id = pets.species_id
             WHERE pets.id = :id",
            ["id" => $id]
        )->fetch() ?: null;
    }

    // Ids of the profile before and after this one (null if there is none)
    public function neighbours($id)
    {
        $prev = $this->db->query("SELECT MAX(id) FROM pets WHERE id < :id", ["id" => $id])->fetchColumn();
        $next = $this->db->query("SELECT MIN(id) FROM pets WHERE id > :id", ["id" => $id])->fetchColumn();
        return ["prev" => $prev ?: null, "next" => $next ?: null];
    }

    public function setStatus($id, $status)
    {
        if (!in_array($status, ["available", "pending", "adopted"], true)) return;
        $this->db->query("UPDATE pets SET status = :s WHERE id = :id", ["s" => $status, "id" => $id]);
    }

    public function images($petId)
    {
        return $this->db->query(
            "SELECT * FROM pet_images WHERE pet_id = :id ORDER BY id",
            ["id" => $petId]
        )->fetchAll();
    }

    public function save($values, $imagePaths = [])
    {
        $name = $values["type"] ?? $values["species_id"] ?? "";
        $values["species_id"] = $this->speciesId($name);
        unset($values["type"]);

        $petId = $this->db->save("pets", "id", $values);

        $this->db->delete("pet_images", "pet_id", $petId);
        foreach ((array)$imagePaths as $path) {
            $path = trim($path);
            if ($path !== "") {
                $this->db->insert("pet_images", ["pet_id" => $petId, "file_path" => $path]);
            }
        }
        return $petId;
    }

    private function speciesId($name)
    {
        $name = trim((string)$name) ?: "Other";

        if (ctype_digit($name)) {
            $row = $this->db->query("SELECT species_id FROM species WHERE species_id = :n", ["n" => $name])->fetch();
            if ($row) return $row["species_id"];
        }

        $row = $this->db->query("SELECT species_id FROM species WHERE species_type = :n", ["n" => $name])->fetch();
        if ($row) return $row["species_id"];

        return $this->db->insert("species", ["species_type" => $name]);
    }

    public function delete($id)
    {
        $this->db->delete("pet_images", "pet_id", $id);
        $this->db->delete("pets", "id", $id);
    }

    public function findForEmail($id)
    {
        $stmt = $this->db->db()->prepare(
            'SELECT p.*, s.species_type, u.full_name, u.email AS user_email
         FROM pets p
         JOIN species s ON s.species_id = p.species_id
         JOIN users u ON u.user_id = p.user_id
         WHERE p.id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findWithOwner(int $id) {
        $sql = "SELECT p.*, s.species_type, s.species_type AS type,
                   COALESCE(u.full_name, p.email) AS created_by,
                   COALESCE(u.email, p.email)     AS owner_email,
                   u.contact                      AS user_contact
            FROM pets p
            LEFT JOIN species s ON s.species_id = p.species_id
            LEFT JOIN users u   ON u.email = p.email
            WHERE p.id = :id";
        $st = $this->db->db()->prepare($sql);
        $st->execute([':id' => $id]);
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }


}
