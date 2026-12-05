<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    // Tujuan setelah login: admin ke panel, pelanggan ke beranda
    private function homeFor(?string $role): string
    {
        return $role === 'admin' ? 'admin' : '/';
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to($this->homeFor(session()->get('user_role')));
        }
        return view('auth/login', ['title' => "Sign In - EL's Store"]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())
            ->where('email', trim((string) $this->request->getPost('email')))
            ->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('errors', ['Email atau password salah.']);
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_role'  => $user['role'],
        ]);

        return redirect()->to($this->homeFor($user['role']))
            ->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to($this->homeFor(session()->get('user_role')));
        }
        return view('auth/register', ['title' => "Sign Up - EL's Store"]);
    }

    public function attemptRegister()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
        ];

        $messages = [
            'email' => ['is_unique' => 'Email sudah terdaftar.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new UserModel())->insert([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
        ]);

        return redirect()->to('login')->with('success', 'Registrasi berhasil, silakan Sign In.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}