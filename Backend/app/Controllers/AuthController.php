<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;

class AuthController extends Controller
{
    use ResponseTrait;

    /**
     * User registration endpoint (helper for testing the API)
     */
    public function register()
    {
        $userModel = new UserModel();

        // Get JSON Input
        $json = $this->request->getJSON(true);
        
        if (empty($json)) {
            return $this->fail('Request body cannot be empty', 400);
        }

        // Validate data using Model validation rules
        if (!$userModel->validate($json)) {
            return $this->fail($userModel->errors(), 400);
        }

        // Save new user (UserModel hashes the password automatically beforeInsert)
        $userData = [
            'username' => $json['username'],
            'password' => $json['password'],
        ];

        try {
            $userModel->insert($userData);
            return $this->respondCreated([
                'status'  => 201,
                'message' => 'Registrasi user berhasil.',
                'data'    => [
                    'username' => $json['username']
                ]
            ], 'User registered successfully');
        } catch (\Exception $e) {
            return $this->failServerError('Gagal menyimpan user: ' . $e->getMessage());
        }
    }

    /**
     * User login endpoint
     */
    public function login()
    {
        $userModel = new UserModel();

        // Get JSON Input
        $json = $this->request->getJSON(true);

        if (empty($json) || !isset($json['username']) || !isset($json['password'])) {
            return $this->fail('Username dan password wajib diisi.', 400);
        }

        $username = $json['username'];
        $password = $json['password'];

        // Find user by username
        $user = $userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->failUnauthorized('Username atau password salah.');
        }

        // Load custom JWT helper
        helper('jwt');

        // Generate JWT Token
        $payload = [
            'id'       => $user['id'],
            'username' => $user['username']
        ];

        // Token expires in 2 hours (7200 seconds)
        $token = generate_jwt($payload, null, 7200);

        return $this->respond([
            'status'  => 200,
            'message' => 'Login berhasil.',
            'data'    => [
                'token' => $token,
                'user'  => [
                    'id'       => $user['id'],
                    'username' => $user['username']
                ]
            ]
        ], 200);
    }
}
