<?php
namespace App\Models\Contracts;
use PDO;
use Config\Database;
abstract class BaseModel{
    protected $db;
    protected $table;
    public function __construct(){
        $this->db = Database::getInstance()->getConnection();
    }
    public function insert(array $data): bool{
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $query = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($data);
    }
    public function update(int $id, array $data): bool{
        $columns = array_keys($data);
        $setClause = join(", ", array_map(fn($col) => "$col = :$col", $columns));
        $query = "UPDATE {$this->table} SET $setClause WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }
    public function delete(int $id){
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    public function findById(int $id, string $primaryKey = 'id'): ?array
    {
        $query = "SELECT * FROM {$this->table} WHERE {$primaryKey} = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findAll(): array
    {
        $query = "SELECT * FROM {$this->table}";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
