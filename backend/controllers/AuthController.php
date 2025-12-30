<?php

class AuthController extends BaseController {
    public function login() {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['email', 'password'],
            'email' => 'email'
        ]);

        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE email = ?",
            [$data['email']]
        );

        if (!$user || !password_verify($data['password'], $user['password_hash'])) {
            Response::error('Invalid credentials', 401);
        }

        $token = JWT::encode([
            'user_id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role'],
            'store_id' => $user['store_id']
        ]);

        Response::success([
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'store_id' => $user['store_id']
            ]
        ], 'Login successful');
    }

    public function register() {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['email', 'password', 'role', 'store_id'],
            'email' => 'email',
            'min' => ['password', 8]
        ]);

        $existing = $this->db->fetchOne(
            "SELECT id FROM users WHERE email = ?",
            [$data['email']]
        );

        if ($existing) {
            Response::error('Email already exists', 409);
        }

        $userId = $this->db->insert('users', [
            'id' => generateUUID(),
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
            'store_id' => $data['store_id'],
            'created_at' => getCurrentTimestamp()
        ]);

        Response::created(['id' => $userId], 'User registered successfully');
    }

    public function refresh() {
        $payload = AuthMiddleware::authenticate();
        
        $token = JWT::encode([
            'user_id' => $payload['user_id'],
            'email' => $payload['email'],
            'role' => $payload['role'],
            'store_id' => $payload['store_id']
        ]);

        Response::success(['token' => $token], 'Token refreshed');
    }

    public function logout() {
        Response::success([], 'Logged out successfully');
    }
}
