<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends ResourceController
{
    protected $modelName = 'App\Models\ProductModel';
    protected $format    = 'json';

    /**
     * Return an array of resource objects, themselves in associative format
     * GET /products
     */
    public function index()
    {
        $products = $this->model->getProductsWithCategory();
        
        return $this->respond([
            'status'  => 200,
            'message' => 'Berhasil mengambil daftar produk.',
            'data'    => $products
        ], 200);
    }

    /**
     * Return the properties of a resource object
     * GET /products/{id}
     */
    public function show($id = null)
    {
        $product = $this->model->getProductsWithCategory($id);

        if (!$product) {
            return $this->failNotFound("Produk dengan ID $id tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Berhasil mengambil detail produk.',
            'data'    => $product
        ], 200);
    }

    /**
     * Create a new resource object from input
     * POST /products
     */
    public function create()
    {
        // Get JSON Input or POST Input
        $data = $this->request->getJSON(true) ?: $this->request->getPost();

        if (empty($data)) {
            return $this->fail('Data produk tidak boleh kosong.', 400);
        }

        // Validate if category exists
        if (isset($data['category_id'])) {
            $categoryModel = new CategoryModel();
            if (!$categoryModel->find($data['category_id'])) {
                return $this->failValidationError('Kategori dengan ID tersebut tidak ditemukan.');
            }
        }

        // Validate and insert
        if (!$this->model->insert($data)) {
            return $this->fail($this->model->errors(), 400);
        }

        $insertedId = $this->model->getInsertID();
        $newProduct = $this->model->getProductsWithCategory($insertedId);

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Produk berhasil ditambahkan.',
            'data'    => $newProduct
        ]);
    }

    /**
     * Add or update a model resource, from "submitted" data
     * PUT /products/{id}
     */
    public function update($id = null)
    {
        $product = $this->model->find($id);

        if (!$product) {
            return $this->failNotFound("Produk dengan ID $id tidak ditemukan.");
        }

        // Get Input (PUT request sends JSON raw body or application/x-www-form-urlencoded)
        $data = $this->request->getJSON(true) ?: $this->request->getRawInput();

        if (empty($data)) {
            return $this->fail('Data update tidak boleh kosong.', 400);
        }

        // Validate if category is being updated and exists
        if (isset($data['category_id']) && $data['category_id'] != $product['category_id']) {
            $categoryModel = new CategoryModel();
            if (!$categoryModel->find($data['category_id'])) {
                return $this->failValidationError('Kategori dengan ID tersebut tidak ditemukan.');
            }
        }

        // We only validate fields that are provided in the update request
        // CI4 Model update handles validation automatically, but let's make sure
        // we set validation rules dynamic if needed, or just let update run.
        if (!$this->model->update($id, $data)) {
            return $this->fail($this->model->errors(), 400);
        }

        $updatedProduct = $this->model->getProductsWithCategory($id);

        return $this->respond([
            'status'  => 200,
            'message' => "Produk dengan ID $id berhasil diperbarui.",
            'data'    => $updatedProduct
        ], 200);
    }

    /**
     * Delete a model resource by its primary key
     * DELETE /products/{id}
     */
    public function delete($id = null)
    {
        $product = $this->model->find($id);

        if (!$product) {
            return $this->failNotFound("Produk dengan ID $id tidak ditemukan.");
        }

        if ($this->model->delete($id)) {
            return $this->respondDeleted([
                'status'  => 200,
                'message' => "Produk dengan ID $id berhasil dihapus."
            ]);
        }

        return $this->failServerError("Gagal menghapus produk dengan ID $id.");
    }
}
