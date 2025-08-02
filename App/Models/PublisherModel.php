<?php
namespace App\Models;
use App\Models\Contracts\BaseModel;
class PublisherModel extends BaseModel{
    protected string $table = 'publishers';
    protected string $primaryKey = 'publisher_id';
}