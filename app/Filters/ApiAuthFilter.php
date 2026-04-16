<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ApiTokenModel;
use App\Models\UserModel;

class ApiAuthFilter implements FilterInterface
{
    /**
     * Ang 'before' ay tumatakbo bago makarating sa Controller.
     * Dito natin chine-check kung valid ang Bearer Token.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Kunin ang Authorization header mula sa Postman
        $authHeader = $request->getServer('HTTP_AUTHORIZATION');

        // Check kung may 'Bearer <token>' sa header
        if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => 'error', 'message' => 'Token required (Bearer Token).']);
        }

        $tokenString = $matches[1];
        $tokenModel  = new ApiTokenModel();
        
        // Hanapin ang token sa database at i-check kung hindi pa expired
        $foundToken  = $tokenModel->where('token', $tokenString)
                                  ->where('expires_at >', date('Y-m-d H:i:s'))
                                  ->first();

        if (!$foundToken) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => 'error', 'message' => 'Invalid or expired token.']);
        }

        // I-attach ang user info sa request para magamit sa StudentsController
        $userModel = new UserModel();
        $user = $userModel->find($foundToken['user_id']);
        
        // Importante ito para sa role check (teacher/admin)
        $request->apiUser = $user;

        return $request;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Karaniwang walang laman ito para sa auth filters
    }
}