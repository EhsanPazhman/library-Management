<?php
namespace App\Models;
use App\Models\Contracts\BaseModel;
class BookModel extends BaseModel{
    protected string $table = 'books';
    protected string $primaryKey = 'book_id';
}