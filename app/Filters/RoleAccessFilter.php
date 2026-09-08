<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleAccessFilter implements FilterInterface
{
    protected $allowedPrefix = [
        'administrator' => ['*'],
        'ka_upt'        => ['dashboard', 'laporan', 'logout'],
        'kadin'         => ['dashboard', 'laporan', 'logout'],
        'kabid'         => ['dashboard', 'laporan', 'logout'],
        'operator'      => ['dashboard', 'timbangan', 'logout'],
        'admin'         => ['dashboard', 'user', 'role', 'kecamatan', 'truck', 'sopir', 'tps', 'logout'],
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        $uri = trim($request->getUri()->getPath(), '/');

        // Buang segmen "index.php" kalau muncul di depan path
        // (terjadi saat mod_rewrite/.htaccess tidak aktif di server)
        if (str_starts_with($uri, 'index.php')) {
            $uri = ltrim(substr($uri, strlen('index.php')), '/');
        }

        $segments = explode('/', $uri);
        $prefix = $segments[0] !== '' ? $segments[0] : 'dashboard';

        if ($prefix === 'dashboard') {
            return;
        }

        $role = strtolower(trim((string) session()->get('role')));

        if (!isset($this->allowedPrefix[$role])) {
            return redirect()->to('/dashboard')->with('error', 'Role Anda tidak dikenali sistem. Hubungi administrator!');
        }

        $allowed = $this->allowedPrefix[$role];

        if (in_array('*', $allowed)) {
            return;
        }

        if (!in_array($prefix, $allowed)) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini!');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}