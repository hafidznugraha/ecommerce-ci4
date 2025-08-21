<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'slug', 'description', 'price', 'stock',
        'category_id', 'image', 'created_at', 'updated_at'
    ];
}