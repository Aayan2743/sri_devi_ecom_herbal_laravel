<?php
namespace App\Services\Shipping;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ShipmozoService
{
    protected string $baseUrl;

    protected string $publicKey;

    protected string $privateKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.shipmozo.base_url'),
            '/'
        );

        $this->publicKey = config('services.shipmozo.public_key');

        $this->privateKey = config('services.shipmozo.private_key');

        if (
            empty($this->baseUrl) ||
            empty($this->publicKey) ||
            empty($this->privateKey)
        ) {
            throw new RuntimeException(
                'Shipmozo API configuration is missing.'
            );
        }
    }

    /**
     * Check Shipmozo API connectivity.
     * GET /info does not require authentication.
     */
    public function checkConnection(): array
    {
        $response = Http::acceptJson()
            ->timeout(20)
            ->get($this->baseUrl . '/info');

        return [
            'http_status' => $response->status(),
            'success'     => $response->successful()
            && (string) $response->json('result') === '1',
            'message'     => $response->json('message'),
            'data'        => $response->json('data'),
        ];
    }

    /**
     * Send authenticated GET request.
     */
    public function get(string $endpoint, array $params = []): array
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'public-key'  => $this->publicKey,
                'private-key' => $this->privateKey,
            ])
            ->timeout(30)
            ->get($this->baseUrl . '/' . ltrim($endpoint, '/'), $params);

        return $this->handleResponse($response);
    }

/**
 * Send authenticated POST request.
 */
    public function post(string $endpoint, array $data = []): array
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'public-key'  => $this->publicKey,
                'private-key' => $this->privateKey,
            ])
            ->timeout(30)
            ->post($this->baseUrl . '/' . ltrim($endpoint, '/'), $data);

        return $this->handleResponse($response);
    }

/**
 * Handle Shipmozo API response.
 */
    protected function handleResponse($response): array
    {
        $result = $response->json();

        if (! $response->successful() || ! is_array($result)) {
            throw new \RuntimeException(
                'Shipmozo API HTTP error: ' . $response->status()
            );
        }

        if ((string) ($result['result'] ?? '0') !== '1') {
            throw new \RuntimeException(
                $result['message'] ?? 'Shipmozo API request failed.'
            );
        }

        return $result;
    }
}
