<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    public function login()
    {
        $model = new UserModel();

        $json = $this->request->getJSON();

        $user = $model
            ->where('username', $json->username)
            ->first();

        if (!$user) {
            return $this->failUnauthorized('Username tidak ditemukan');
        }

        if (!password_verify($json->password, $user['password'])) {
            return $this->failUnauthorized('Password salah');
        }

        return $this->respond([
            'status' => true,
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ]
        ]);
    }
}
