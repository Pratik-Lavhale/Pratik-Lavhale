<?php

class AuthMiddleware {
    public static function authenticate() {
        try {
            $token = JWT::getBearerToken();
            
            if (!$token) {
                Response::unauthorized('No token provided');
            }

            $payload = JWT::decode($token);
            return $payload;
        } catch (Exception $e) {
            Response::unauthorized($e->getMessage());
        }
    }

    public static function requireRole($allowedRoles) {
        $user = self::authenticate();
        
        if (!in_array($user['role'], $allowedRoles)) {
            Response::forbidden('Insufficient permissions');
        }
        
        return $user;
    }
}
