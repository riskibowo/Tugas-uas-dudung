<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Inspect Authorization header for valid Bearer token before controller execution
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Get Authorization header from server or request headers
        $authHeader = $request->getServer('HTTP_AUTHORIZATION') ?: $request->getHeaderLine('Authorization');

        if (empty($authHeader)) {
            return $this->unauthorizedResponse('Token otentikasi tidak disediakan.');
        }

        // Match Bearer token pattern
        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return $this->unauthorizedResponse('Format token salah. Harus menggunakan Bearer token.');
        }

        $token = $matches[1];

        // Load the custom JWT helper
        helper('jwt');

        // Validate token
        $decoded = validate_jwt($token);

        if ($decoded === false) {
            return $this->unauthorizedResponse('Token tidak valid atau telah kedaluwarsa.');
        }

        // Attach decoded user data to request object for use in controllers
        $request->user = (object) $decoded;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after request
    }

    /**
     * Helper to return standard 401 JSON response
     */
    private function unauthorizedResponse(string $message)
    {
        $response = service('response');
        $response->setStatusCode(401);
        
        return $response->setJSON([
            'status'  => 401,
            'error'   => 'Unauthorized',
            'message' => $message
        ]);
    }
}
