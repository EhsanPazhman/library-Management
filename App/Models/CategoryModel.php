<?php
namespace App\Models;
use App\Models\Contracts\BaseModel;
class CategoryModel extends BaseModel{
   protected string $table = 'categories';
   protected string $primaryKey = 'category_id';
}