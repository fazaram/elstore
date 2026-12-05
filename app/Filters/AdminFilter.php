<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('login')->with('errors', ['Silakan Sign In terlebih dahulu.']);
        }

        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/')->with('errors', ['Kamu tidak punya akses ke halaman admin.']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}