<?php

require_once __DIR__ . '/../config/JWTConfig.php';

class AuthMiddleware {
    
    public static function authenticate() {
        $headers = getallheaders();
        
        if(!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(['message' => 'No token provided']);
            exit();
        }

        $authHeader = $headers['Authorization'];
        $token = str_replace('Bearer ', '', $authHeader);

        try {
            $decoded = self::decodeToken($token);
            return $decoded;
        } catch(Exception $e) {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid token: ' . $e->getMessage()]);
            exit();
        }
    }

    public static function createToken($user_id, $email) {
        $issued_at = time();
        $expiration_time = $issued_at + JWTConfig::$expire_time;

        $payload = [
            'iss' => JWTConfig::$issuer,
            'aud' => JWTConfig::$audience,
            'iat' => $issued_at,
            'exp' => $expiration_time,
            'data' => [
                'user_id' => $user_id,
                'email' => $email
            ]
        ];

        return self::encodeToken($payload);
    }

    private static function encodeToken($payload) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode($payload);

        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);

        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWTConfig::$secret_key, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    private static function decodeToken($token) {
        $tokenParts = explode('.', $token);
        
        if(count($tokenParts) != 3) {
            throw new Exception('Invalid token structure');
        }

        $header = base64_decode($tokenParts[0]);
        $payload = base64_decode($tokenParts[1]);
        $signatureProvided = $tokenParts[2];

        // Verify signature
        $base64UrlHeader = self::base64UrlEncode($header);
        $base64UrlPayload = self::base64UrlEncode($payload);
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWTConfig::$secret_key, true);
        $base64UrlSignature = self::base64UrlEncode($signature);

        if($base64UrlSignature !== $signatureProvided) {
            throw new Exception('Invalid signature');
        }

        $payload = json_decode($payload, true);

        // Check expiration
        if($payload['exp'] < time()) {
            throw new Exception('Token expired');
        }

        return $payload['data'];
    }

    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
