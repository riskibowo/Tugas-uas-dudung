<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'description'];

    // Validation rules
    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[100]|is_unique[categories.name,id,{id}]',
        'description' => 'permit_empty|string',
    ];

    protected $validationMessages = [
        'name' => [
            'is_unique' => 'Nama kategori ini sudah terdaftar.',
        ],
    ];
}
