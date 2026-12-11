<?php

namespace App\Filters;

use App\Models\ApiTokenModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Requires a valid "Authorization: Bearer <token>" header. */
class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ((new ApiTokenModel())->userFromHeader($request->getHeaderLine('Authorization')) === null) {
            return service('response')->setStatusCode(401)
                ->setHeader('WWW-Authenticate', 'Bearer')
                ->setJSON(['status' => 401, 'error' => 401, 'messages' => ['error' => 'A valid token is required.']]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
