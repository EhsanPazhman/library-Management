<?php
namespace App\Models;
use App\Models\Contracts\BaseModel;
class BorrowingModel extends BaseModel{
    protected string $table = 'borrowing';
    protected string $primaryKey = 'borrow_id';
}

