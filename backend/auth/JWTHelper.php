<?php
namespace App\Auth;

/**
 * JWTHelper - Handle JWT token generation and validation
 * Implements secure JWT authentication without external libraries
 */
class JWTHelper {
    private $secret;
    private $algorithm = 'HS256';
    private $expirationTime = 3600; // 1 hour
    
    public function __construct($config) {
        $this->secret = $config['jwt']['secret'];
        if (isset($config['jwt']['expiry'])) {
            $this->expirationTime = $config['jwt']['expiry'];
        }
    }
    
    /**
     * Generate JWT token
     */
    public function generateToken($userId, $email, $role) {
        $header = [
            'typ' => 'JWT',
            'alg' => $this->algorithm
        ];
        
        $payload = [
            'iss' => 'burch-parking-system',
            'iat' => time(),
            'exp' => time() + $this->expirationTime,
            'user_id' => $userId,
            'email' => $email,
            'role' => $role
        ];
        
        $headerEncoded = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        
        $signature = hash_hmac(
            'sha256',
            "$headerEncoded.$payloadEncoded",
            $this->secret,
            true
        );
        $signatureEncoded = $this->base64UrlEncode($signature);
        
        return "$headerEncoded.$payloadEncoded.$signatureEncoded";
    }
    
    /**
     * Validate and decode JWT token
     */
    public function validateToken($token) {
        if (empty($token)) {
            return false;
        }
        
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }
        
        list($headerEncoded, $payloadEncoded, $signatureProvided) = $parts;
        
        // Verify signature
        $signature = hash_hmac(
            'sha256',
            "$headerEncoded.$payloadEncoded",
            $this->secret,
            true
        );
        $signatureEncoded = $this->base64UrlEncode($signature);
        
        if (!hash_equals($signatureEncoded, $signatureProvided)) {
            return false;
        }
        
        // Decode payload
        $payload = json_decode($this->base64UrlDecode($payloadEncoded), true);
        
        // Check expiration
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return false;
        }
        
        return $payload;
    }
    
    /**
     * Extract token from Authorization header
     */
    public function extractTokenFromHeader() {
        $headers = getallheaders();
        
        if (isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
            if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }
    
    /**
     * Get current authenticated user from token
     */
    public function getCurrentUser() {
        $token = $this->extractTokenFromHeader();
        if (!$token) {
            return null;
        }
        
        return $this->validateToken($token);
    }
    
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}