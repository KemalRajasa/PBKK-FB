<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $returnType    = 'array';
    protected $allowedFields = ['category', 'name', 'description', 'price', 'icon'];
}
