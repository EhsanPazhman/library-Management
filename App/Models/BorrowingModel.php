<?php
namespace App\Models;
use App\Models\Contracts\BaseModel;
class BorrowingModel extends BaseModel{
    protected string $table = 'borrowing';
    protected string $primaryKey = 'borrow_id';
    public function getWithDetails(): array {
        $sql = "SELECT 
                    b.borrow_id,
                    u.first_name AS first_name,
                    b.book_title,
                    b.borrow_date,
                    b.return_date,
                    b.status
                FROM borrowing b
                JOIN users u ON b.user_id = u.user_id
                ORDER BY b.borrow_date DESC";
        return $this->query($sql);
    }
}

