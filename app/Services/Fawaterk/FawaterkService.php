<?php

namespace App\Services\Fawaterk;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FawaterkService
{
    /** @var string */
    protected $baseUrl;

    /** @var string */
    protected $tokenUrl;

    /** @var string */
    protected $clientId;

    /** @var string */
    protected $clientSecret;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.fawaterk.base_url', 'https://app.fawaterk.com'), '/');
        $this->tokenUrl = (string) config('services.fawaterk.token_url', $this->baseUrl . '/oauth/token');
        $this->clientId = (string) config('services.fawaterk.client_id');
        $this->clientSecret = (string) config('services.fawaterk.client_secret');
    }

    public function getAccessToken(): string
    {
        $cacheKey = 'fawaterk_oauth_access_token';
        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        if ($this->clientId === '' || $this->clientSecret === '') {
            throw new RuntimeException('Fawaterk credentials are not configured.');
        }

        $response = $this->httpPostJson($this->tokenUrl, [
            'grant_type' => 'client_credentials',
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'scope' => '*',
        ], false);

        $token = $response['access_token'] ?? null;
        if (!$token) {
            Log::error('Fawaterk OAuth failed', ['response' => $response]);
            throw new RuntimeException('Unable to obtain Fawaterk access token.');
        }

        $expiresIn = (int) ($response['expires_in'] ?? 3600);
        Cache::put($cacheKey, $token, max(60, $expiresIn - 120));

        return $token;
    }

    /**
     * Create hosted checkout transaction (customer picks method on Fawaterk page).
     *
     * @param array $payload
     * @return array
     */
    public function createTransaction(array $payload): array
    {
        return $this->httpPostJson($this->baseUrl . '/api/v3/createTransaction', $payload, true);
    }

    /**
     * @param string $url
     * @param array $body
     * @param bool $auth
     * @return array
     */
    protected function httpPostJson(string $url, array $body, bool $auth): array
    {
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
        ];

        if ($auth) {
            $headers[] = 'Authorization: Bearer ' . $this->getAccessToken();
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($body),
            CURLOPT_TIMEOUT => 60,
        ]);

        $raw = curl_exec($ch);
        $errno = curl_errno($ch);
        $error = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno) {
            throw new RuntimeException('Fawaterk request failed: ' . $error);
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            throw new RuntimeException('Invalid Fawaterk response (HTTP ' . $httpCode . ').');
        }

        if ($httpCode >= 400) {
            Log::error('Fawaterk API error', [
                'url' => $url,
                'http' => $httpCode,
                'body' => $decoded,
            ]);
            $message = is_string($decoded['message'] ?? null)
                ? $decoded['message']
                : 'Fawaterk API error (HTTP ' . $httpCode . ')';
            throw new RuntimeException($message);
        }

        return $decoded;
    }
}
