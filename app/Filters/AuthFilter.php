<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Usage in routes: ['filter' => 'auth:admin'], 'auth:staff', 'auth:student'.
 * Not logged in -> home page. Wrong role -> that user's own area.
 */
class AuthFilter implements FilterInterface
{
    private const HOME = [
        'admin'   => 'admin',
        'staff'   => 'staff',
        'student' => 'student',
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (! $user) {
            return redirect()->to('/');
        }

        $role = $user['role'] ?? '';

        if (! empty($arguments) && ! in_array($role, $arguments, true)) {
            return redirect()->to(self::HOME[$role] ?? '/');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}