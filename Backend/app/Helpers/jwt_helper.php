<?php

if (!function_exists('base64url_encode')) {
    function base64url_encode(string $data): string
    {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }
}

if (!function_exists('base64url_decode')) {
    function base64url_decode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(str_replace(['-', '_'], ['+', '/'], $data));
    }
}

if (!function_exists('generate_jwt')) {
    /**
     * Generate a simple JWT token
     */
    function generate_jwt(array $payload, ?string $secretKey = null, int $expirySeconds = 3600): string
    {
        $secretKey = $secretKey ?? env('JWT_SECRET', 'e_inventory_secret_key_2026_uas');
        
        $header = json_encode([
            'alg' => 'HS256',
            'typ' => 'JWT'
        ]);

        // Add standard claims
        $payload['iat'] = time();
        $payload['exp'] = time() + $expirySeconds;

        $base64UrlHeader  = base64url_encode($header);
        $base64UrlPayload = base64url_encode(json_encode($payload));

        $signature = hash_hmac('sha256', $base64UrlHeader . '.' . $base64UrlPayload, $secretKey, true);
        $base64UrlSignature = base64url_encode($signature);

        return $base64UrlHeader . '.' . $base64UrlPayload . '.' . $base64UrlSignature;
    }
}

if (!function_exists('validate_jwt')) {
    /**
     * Validate a JWT token and return decoded payload, or false if invalid/expired
     */
    function validate_jwt(string $token, ?string $secretKey = null)
    {
        $secretKey = $secretKey ?? env('JWT_SECRET', 'e_inventory_secret_key_2026_uas');

        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }

        list($headerEncoded, $payloadEncoded, $signatureEncoded) = $parts;

        // Verify signature
        $signature = hash_hmac('sha256', $headerEncoded . '.' . $payloadEncoded, $secretKey, true);
        if (!hash_equals(base64url_encode($signature), $signatureEncoded)) {
            return false; // Signature doesn't match
        }

        $payload = json_decode(base64url_decode($payloadEncoded), true);

        // Check expiration
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return false; // Token expired
        }

        return $payload;
    }
}
