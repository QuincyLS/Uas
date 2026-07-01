<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class Auth extends BaseController
{
    use ResponseTrait;

    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function register()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (! $this->validateData($data, [
            'name'     => 'required|min_length[3]|max_length[150]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ])) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->userModel->insert([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Registrasi berhasil, silakan login.',
        ]);
    }

    public function login()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $user = $this->userModel->findByEmail($data['email'] ?? '');

        if (! $user || ! password_verify($data['password'] ?? '', $user['password'])) {
            return $this->fail('Email atau password salah.', 401);
        }

        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Login berhasil.',
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return $this->respond(['status' => 'success', 'message' => 'Berhasil logout.']);
    }

    public function me()
    {
        if (! session()->get('user_id')) {
            return $this->fail('Belum login.', 401);
        }
        return $this->respond([
            'status' => 'success',
            'user'   => ['id' => session()->get('user_id'), 'name' => session()->get('user_name')],
        ]);
    }
}