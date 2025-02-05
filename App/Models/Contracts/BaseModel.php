<?php
namespace App\Models\Contracts;

use PDO;
use Config\Database;

abstract class BaseModel {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function insert(array $data): ?int {
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $query = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data) ? (int) $this->db->lastInsertId() : null;
    }

    public function update(int $id, array $data): bool {
        $setClause = implode(", ", array_map(fn($col) => "$col = :$col", array_keys($data)));
        $query = "UPDATE {$this->table} SET $setClause WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete(int $id): bool {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function findById(int $id, string $primaryKey = 'id'): ?array {
        $query = "SELECT * FROM {$this->table} WHERE {$primaryKey} = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findAll(): array {
        $query = "SELECT * FROM {$this->table}";
        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }
}
