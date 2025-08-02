<?php
namespace App\Models;
use App\Models\Contracts\BaseModel;
class authorModel extends BaseModel{
    protected string $table = 'authors';
    protected string $primaryKey = 'author_id';
}