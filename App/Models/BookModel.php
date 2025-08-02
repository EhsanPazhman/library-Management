<?php

namespace App\Models;

use App\Models\Contracts\BaseModel;

class BookModel extends BaseModel
{
    protected string $table = 'books';
    protected string $primaryKey = 'book_id';
    public function getAllWithDetails()
    {
        $sql = "
        SELECT 
            books.book_id,
            books.title,
            books.published_year,
            books.isbn,
    
            authors.author_name AS author,
            publishers.publisher_name AS publisher,
            categories.category_name AS category
    
        FROM books
        LEFT JOIN authors ON books.author_id = authors.author_id
        LEFT JOIN publishers ON books.publisher_id = publishers.publisher_id
        LEFT JOIN categories ON books.category_id = categories.category_id
        ORDER BY books.book_id DESC
    ";


        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }
}
