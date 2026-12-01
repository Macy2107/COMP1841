<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Pet {
    private Database $db;

    public function __construct() { $this->db = new Database(); }

    // Pet + species name (as "type") + its first image
    private function baseSelect() {
        return "SELECT pets.*, species.species_type, species.species_type AS type,
                   users.full_name, users.email, users.address,
                   (SELECT file_path FROM pet_images
                    WHERE pet_images.pet_id = pets.id
                    ORDER BY pet_images.id LIMIT 1) AS file_path
            FROM pets
            JOIN species ON species.species_id = pets.species_id
            LEFT JOIN users ON users.user_id = pets.user_id";
    }

    // All pets, or only the ones matching the search text
    public function all($search = "") {
        $sql    = $this->baseSelect();
        $params = [];
        $search = trim($search);

        if ($search !== "") {
            $sql .= " WHERE (pets.name LIKE :q1 OR species.species_type LIKE :q2
                          OR users.address LIKE :q3 OR pets.story LIKE :q4)";
            $params = ["q1" => "%$search%", "q2" => "%$search%", "q3" => "%$search%", "q4" => "%$search%"];
        }
        return $this->db->query($sql . " ORDER BY pets.id DESC", $params)->fetchAll();
    }

    public function countAvailable() {
        return $this->db->query("SELECT COUNT(*) FROM pets WHERE status = 'available'")->fetchColumn();
    }

    public function waiting($limit = 3) {
        $limit = (int)$limit;
        return $this->db->query(
            $this->baseSelect() . " WHERE pets.status = 'available' ORDER BY pets.id DESC LIMIT $limit"
        )->fetchAll();
    }

    public function find($id) {
        $sql = 'SELECT pets.*,
                   species.species_type AS type,
                   users.full_name AS owner_name,
                   users.full_name AS full_name,
                   users.email,
                   users.address
            FROM pets
            JOIN species ON species.species_id = pets.species_id
            LEFT JOIN users ON pets.user_id = users.user_id
            WHERE pets.id = :id
            LIMIT 1';

        $stmt = $this->db->db()->prepare($sql);   // db() is the PDO object: prepare first, give the id after
        $stmt->execute([':id' => (int) $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    // Ids of the profile before and after this one (null if there is none)
    public function neighbours($id) {
        $prev = $this->db->query("SELECT MAX(id) FROM pets WHERE id < :id", ["id" => $id])->fetchColumn();
        $next = $this->db->query("SELECT MIN(id) FROM pets WHERE id > :id", ["id" => $id])->fetchColumn();
        return ["prev" => $prev ?: null, "next" => $next ?: null];
    }

    public function images($petId) {
        return $this->db->query(
            "SELECT * FROM pet_images WHERE pet_id = :id ORDER BY id",
            ["id" => $petId]
        )->fetchAll();
    }

    public function save($values, $imagePaths = [], $owner = []) {
        $name = $values["type"] ?? $values["species_id"] ?? "";
        $values["species_id"] = $this->speciesId($name);
        unset($values["type"]);

        if (!empty($owner["email"])) {
            $values["user_id"] = $this->saveOwner($owner);
        }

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

    private function saveOwner($owner) {
        $row = $this->db->query("SELECT user_id FROM users WHERE email = :email",
            ["email" => $owner["email"]])->fetch();
        if (!$row) {
            return $this->db->insert("users", $owner);
        }
        $owner["user_id"] = $row["user_id"];
        $this->db->update("users", "user_id", $owner);
        return $row["user_id"];
    }

    private function speciesId($name) {
        $name = trim((string)$name) ?: "Other";

        $row = $this->db->query("SELECT species_id FROM species WHERE species_id = :n", ["n" => $name])->fetch();
        if ($row) return $row["species_id"];

        $row = $this->db->query("SELECT species_id FROM species WHERE species_type = :n", ["n" => $name])->fetch();
        if ($row) return $row["species_id"];

        return $this->db->insert("species", ["species_type" => $name]);
    }

    public function update($table, $key, $values) {
        $set = [];
        foreach ($values as $col => $v) {
            if ($col !== $key) $set[] = "`$col` = :$col";
        }
        $this->db->query("UPDATE `$table` SET " . implode(", ", $set) . " WHERE `$key` = :$key", $values);
    }

    public function delete($id) {
        $this->db->delete("pet_images", "pet_id", $id);
        $this->db->delete("pets", "id", $id);
    }

    public function findWithOwner(int $id) {
        $sql = "SELECT p.*,
                   s.species_type,
                   s.species_type AS type,
                   s.species_type AS species_name,
                   u.full_name,
                   u.full_name    AS owner_name,
                   u.full_name    AS created_by,
                   u.email,
                   u.email        AS owner_email,
                   u.address
            FROM pets p
            LEFT JOIN species s ON s.species_id = p.species_id
            LEFT JOIN users u   ON u.user_id = p.user_id
            WHERE p.id = :id";
        $st = $this->db->db()->prepare($sql);
        $st->execute([':id' => $id]);
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
