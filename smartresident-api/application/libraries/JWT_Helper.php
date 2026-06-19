<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * JWT Helper Library for SmartResident
 * Simple JWT implementation using HMAC-SHA256
 */
class JWT_Helper {

    private $secret_key = 'SmartResident_JWT_Secret_2024_!@#$';
    private $expiration = 86400; // 24 hours

    /**
     * Encode data to JWT token
     */
    public function encode($data) {
        $header = $this->base64url_encode(json_encode([
            'typ' => 'JWT',
            'alg' => 'HS256'
        ]));

        $payload = $this->base64url_encode(json_encode([
            'data' => $data,
            'iat' => time(),
            'exp' => time() + $this->expiration
        ]));

        $signature = $this->base64url_encode(
            hash_hmac('sha256', "$header.$payload", $this->secret_key, true)
        );

        return "$header.$payload.$signature";
    }

    /**
     * Decode JWT token
     */
    public function decode($token) {
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            return false;
        }

        list($header, $payload, $signature) = $parts;

        // Verify signature
        $valid_signature = $this->base64url_encode(
            hash_hmac('sha256', "$header.$payload", $this->secret_key, true)
        );

        if ($signature !== $valid_signature) {
            return false;
        }

        // Decode payload
        $decoded = json_decode($this->base64url_decode($payload));

        if (!$decoded || !isset($decoded->exp)) {
            return false;
        }

        // Check expiration
        if ($decoded->exp < time()) {
            return false;
        }

        return $decoded->data;
    }

    private function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64url_decode($data) {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 3 - (3 + strlen($data)) % 4));
    }
}
