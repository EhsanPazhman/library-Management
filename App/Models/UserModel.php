<?php
namespace App\Models;
use App\Models\Contracts\BaseModel;
use PDO;
class UserModel extends BaseModel{
    protected string $table = 'users';
    protected string $primaryKey = 'user_id';
    public function findByEmail(string $email, string $column = 'email'): ?array
{
    $query = "SELECT * FROM {$this->table} WHERE {$column} = :email LIMIT 1";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}

    public function existsByEmail(string $email): bool {
        $query = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
    public function existsByPhone(string $phone): bool {
        $query = "SELECT COUNT(*) FROM {$this->table} WHERE phone_number = :phone";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }    
    public function createUser(array $data): ?int {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->insert($data);
    }
}