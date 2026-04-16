<?php

namespace App\Controllers\Api;

use App\Models\ApiTokenModel;
use App\Models\UserModel;

/**
 * API Auth Controller
 *
 * POST   /api/v1/auth/token   → exchange email+password for a Bearer token
 * DELETE /api/v1/auth/token   → revoke the current token (requires Bearer auth)
 */
class AuthController extends BaseApiController
{
    /** Token lifetime in seconds (default: 24 h) */
    private const TOKEN_TTL = 86400;

    // ── POST /api/v1/auth/token ───────────────────────────────────────────────

    public function issueToken()
    {
        // Kinukuha ang input mula sa JSON body ng Postman
        $email    = $this->request->getJsonVar('email')    ?? $this->request->getPost('email');
        $password = $this->request->getJsonVar('password') ?? $this->request->getPost('password');

        // Validation: Dapat may laman ang email at password
        if (empty($email) || empty($password)) {
            return $this->badRequest('email and password are required.');
        }

        $userModel  = new UserModel();
        
        // Hahanapin ang user sa 'username' column ng iyong database
        $user       = $userModel->findByEmail($email);

        // Verifying password gamit ang BCRYPT hash
        if (! $user || ! password_verify($password, $user['password'])) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['status' => 'error', 'message' => 'Invalid credentials.']);
        }

        // Generate a cryptographically secure token
        $token          = bin2hex(random_bytes(32));   // 64-char hex string
        $expiresAt      = date('Y-m-d H:i:s', time() + self::TOKEN_TTL);

        // I-save ang token sa api_tokens table
        (new ApiTokenModel())->createToken($user['id'], $token, $expiresAt);

        return $this->created([
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
            'user'       => [
                'id'    => $user['id'],
                'name'  => $user['fullname'], // base sa 'fullname' column mo
                'email' => $user['username'], // base sa 'username' column mo
            ],
        ], 'Token issued.');
    }

    // ── DELETE /api/v1/auth/token ─────────────────────────────────────────────

    public function revokeToken()
    {
        // Kinukuha ang token mula sa Authorization header
        $authHeader = $this->request->getHeaderLine('Authorization');
        $token      = trim(substr($authHeader, 7)); // Tinatanggal ang "Bearer " string

        (new ApiTokenModel())->deleteByToken($token);

        return $this->ok(null, 'Token revoked.');
    }
}