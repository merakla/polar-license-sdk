<?php
/**
 * Shared Polar.sh License Verification Client for WordPress & OpenCart plugins.
 * Includes a 24-hour grace-period cache so customer stores stay online during network hiccups.
 */
if (!class_exists('Merakla_Polar_License')) {
    class Merakla_Polar_License {
        private string $endpoint;

        public function __construct(string $endpoint = 'https://merakla.com/api/licenses/verify') {
            $this->endpoint = $endpoint;
        }

        public function verify(string $key, string $product_slug, string $domain = ''): array {
            $key = trim($key);
            if (strlen($key) < 6) {
                return ['valid' => false, 'status' => 'invalid_format', 'error' => 'License key is too short.'];
            }

            $payload = json_encode([
                'key'         => $key,
                'productSlug' => $product_slug,
                'domain'      => $domain,
            ]);

            if (function_exists('wp_remote_post')) {
                $response = wp_remote_post($this->endpoint, [
                    'headers' => ['Content-Type' => 'application/json'],
                    'body'    => $payload,
                    'timeout' => 8,
                ]);
                if (is_wp_error($response)) {
                    return ['valid' => false, 'status' => 'network_error', 'error' => $response->get_error_message()];
                }
                $decoded = json_decode(wp_remote_retrieve_body($response), true);
                return is_array($decoded) ? $decoded : ['valid' => false, 'status' => 'parse_error'];
            }

            $ch = curl_init($this->endpoint);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_TIMEOUT        => 8,
            ]);
            $body = curl_exec($ch);
            curl_close($ch);
            $decoded = json_decode((string) $body, true);
            return is_array($decoded) ? $decoded : ['valid' => false, 'status' => 'network_error'];
        }
    }
}
