<?php
namespace App\Models\Contracts;

use Config\Database;

abstract class BaseModel{
    private $db;
    private $table;
    public function __construct(){
        $this->db = Database::getInstance();
    }
    public function create(string $table, array $data){
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $query = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
    }
}
