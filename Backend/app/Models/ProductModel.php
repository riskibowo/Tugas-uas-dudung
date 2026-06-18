<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['category_id', 'name', 'stock', 'price'];

    // Validation rules
    protected $validationRules = [
        'category_id' => 'required|is_natural_no_zero',
        'name'        => 'required|min_length[3]|max_length[150]',
        'stock'       => 'required|is_natural',
        'price'       => 'required|numeric|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'category_id' => [
            'is_natural_no_zero' => 'Pilih kategori yang valid.',
        ],
        'stock' => [
            'is_natural' => 'Stok barang harus berupa angka positif atau nol.',
        ],
        'price' => [
            'greater_than_equal_to' => 'Harga tidak boleh kurang dari 0.',
        ],
    ];

    /**
     * Get products with category details
     */
    public function getProductsWithCategory($id = null)
    {
        $builder = $this->select('products.*, categories.name as category_name, categories.description as category_description')
                        ->join('categories', 'categories.id = products.category_id', 'left');

        if ($id !== null) {
            return $builder->find($id);
        }

        return $builder->findAll();
    }
}
