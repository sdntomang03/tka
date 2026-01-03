<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Cek apakah sudah login
        if (! service('authentication')->check()) {
            return redirect()->to(route_to('login'));
        }

        // 2. Cek apakah user memiliki role admin
        if (! in_groups('admin')) {
            return redirect()->to('/')
                ->with('error', 'Akses Ditolak: Anda tidak memiliki izin sebagai Administrator.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu aksi setelah request
    }
}
