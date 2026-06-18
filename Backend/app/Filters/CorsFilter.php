<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CorsFilter implements FilterInterface
{
    /**
     * Set CORS headers globally and handle OPTIONS preflight requests
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $response = service('response');

        // Set CORS headers on CodeIgniter's response object
        $response->setHeader("Access-Control-Allow-Origin", "*");
        $response->setHeader("Access-Control-Allow-Headers", "Content-Type, Authorization, X-Requested-With, X-API-KEY");
        $response->setHeader("Access-Control-Allow-Methods", "GET, POST, OPTIONS, PUT, DELETE");

        // Handle preflight OPTIONS requests immediately
        if (strtolower($request->getMethod()) === 'options') {
            $response->setStatusCode(200);
            return $response; // Returning response terminates the request cycle and sends it immediately
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after request
    }
}
