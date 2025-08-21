<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth_view'); // sesuaikan dengan nama file view login kamu
    }

    public function register()
    {
        $userModel = new UserModel();
        $email = $this->request->getPost('email');

        // Cek jika email sudah terdaftar
        $existing = $userModel->where('email', $email)->first();
        if ($existing) {
            return redirect()->back()
                ->with('error', 'Email sudah terdaftar.')
                ->with('auth_type', 'register')
                ->withInput();
        }

        $data = [
            'name'       => $this->request->getPost('name'),
            'email'      => $email,
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role_id'    => 2,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $userModel->insert($data);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function login()
    {
        return view('auth/login_register'); // ini menampilkan halaman login + register
    }

    public function loginPost()
    {
        $userModel = new UserModel();
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id' => $user['id'],
                'name'    => $user['name'],
                'email'   => $user['email'],
                'logged_in' => true
            ]);
            return redirect()->to('/');
        } else {
            return redirect()->back()->with('error', 'Email atau password salah.');
        }
    }
}
