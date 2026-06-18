<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use App\Models\CategoryModel;

class UserAndCategorySeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $db->query('SET FOREIGN_KEY_CHECKS = 0;');

        // 1. Seed Users
        $userModel = new UserModel();
        
        // Clear existing data (optional, but good for clean start during testing)
        $userModel->truncate();

        $userData = [
            'username'   => 'admin',
            'password'   => 'password123', // Will be hashed automatically by UserModel beforeInsert callback
            'created_at' => date('Y-m-d H:i:s'),
        ];
        
        $userModel->insert($userData);

        // 2. Seed Categories
        $categoryModel = new CategoryModel();
        $categoryModel->truncate();

        $categories = [
            [
                'name'        => 'Elektronik',
                'description' => 'Peralatan elektronik seperti laptop, smartphone, dan aksesorisnya.',
            ],
            [
                'name'        => 'Alat Tulis Kantor',
                'description' => 'Perlengkapan menulis dan keperluan kantor sehari-hari.',
            ],
            [
                'name'        => 'Peralatan Rumah Tangga',
                'description' => 'Peralatan kebersihan, perkakas, dan inventaris rumah tangga.',
            ],
        ];

        foreach ($categories as $category) {
            $categoryModel->insert($category);
        }

        $db->query('SET FOREIGN_KEY_CHECKS = 1;');
    }
}
