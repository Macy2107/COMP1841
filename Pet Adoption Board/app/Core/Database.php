<?php
namespace App\Core;

use PDO;

class Database {
    protected PDO $db;

    public function __construct() {
        $connect = (require __DIR__ . "/../../config/config.php")["db"];

        $this->db = new PDO(
            "mysql:unix_socket={$connect['socket']};dbname={$connect['name']};charset=utf8mb4",
            $connect["user"],
            $connect["pass"],
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    public function db() {
        return $this->db;
    }

    public function query($sql, $values = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($values);
        return $stmt;
    }

    // [$table, $field, $value]
    public function find($table, $field, $value) {
        return $this->query("SELECT * FROM `$table` WHERE `$field` = :v", ["v" => $value])->fetchAll();
    }

    public function insert($table, $values) {
        $cols = array_keys($values);
        $sql = "INSERT INTO `$table` (`" . implode("`,`", $cols) . "`) VALUES (:" . implode(",:", $cols) . ")";
        $this->query($sql, $values);
        return $this->db->lastInsertId();
    }

    public function update($table, $key, $values) {
        $set = [];
        foreach ($values as $col => $v) {
            if ($col !== $key) $set[] = "`$col` = :$col";
        }
        $this->query("UPDATE `$table` SET " . implode(", ", $set) . " WHERE `$key` = :$key", $values);
    }

    // Empty id = add new, otherwise edit
    public function save($table, $key, $values) {
        if (empty($values[$key])) {
            unset($values[$key]);
            return $this->insert($table, $values);
        }
        $this->update($table, $key, $values);
        return $values[$key];
    }

    public function delete($table, $field, $value) {
        $this->query("DELETE FROM `$table` WHERE `$field` = :v", ["v" => $value]);
    }

}