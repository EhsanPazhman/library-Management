<?php

namespace App\Models\Contracts;

use PDO;
use Config\Database;
use InvalidArgumentException;

abstract class BaseModel
{
    protected $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function insert(array $data): ?int
    {
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $query = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data) ? (int) $this->db->lastInsertId() : null;
    }

    public function update(int $id, array $data): bool
    {
        $setClause = implode(", ", array_map(fn($col) => "$col = :$col", array_keys($data)));
        $query = "UPDATE {$this->table} SET $setClause WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function findById(int $id): ?object
    {
        $query = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ) ?: null;
    }
    public function search(string $keyword, array $columns = [], int $limit = 10): array
    {
        $whereParts = [];
        $params = [];
        foreach ($columns as $index => $col) {
            $paramName = ":keyword$index";
            $whereParts[] = "$col LIKE $paramName";
            $params[$paramName] = '%' . $keyword . '%';
        }
        $where = implode(' OR ', $whereParts);
        $sql = "SELECT * FROM {$this->table} WHERE $where LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function findAll(): array
    {
        $query = "SELECT * FROM {$this->table}";
        return $this->db->query($query)->fetchAll(PDO::FETCH_OBJ);
    }
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
