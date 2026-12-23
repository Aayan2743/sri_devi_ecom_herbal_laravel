<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class IndiaPostService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('indiapost.base_url'), '/');
    }

    public function login(): array
    {
        $response = Http::acceptJson()
            ->asJson()
            ->post($this->baseUrl . '/access/login', [
                'username' => config('indiapost.username'),
                'password' => config('indiapost.password'),
            ]);

        if (! $response->successful()) {
            throw new RuntimeException(
                'India Post login failed: ' . $response->body()
            );
        }

        $data = $response->json();

        // Confirm exact response keys from API documentation.
        $accessToken  = data_get($data, 'access_token');
        $refreshToken = data_get($data, 'refresh_token');

        if (! $accessToken || ! $refreshToken) {
            throw new RuntimeException(
                'India Post token fields were not found. Check the login response.'
            );
        }

        Cache::put('indiapost_access_token', $accessToken, now()->addMinutes(50));
        Cache::put('indiapost_refresh_token', $refreshToken, now()->addDays(7));

        return $data;
    }

    public function refreshToken(): array
    {
        $refreshToken = Cache::get('indiapost_refresh_token');

        if (! $refreshToken) {
            return $this->login();
        }

        $response = Http::acceptJson()
            ->asJson()
            ->withToken($refreshToken)
            ->post($this->baseUrl . '/access/TokenWithRtoken', []);

        if (! $response->successful()) {
            Cache::forget('indiapost_access_token');
            Cache::forget('indiapost_refresh_token');

            return $this->login();
        }

        $data = $response->json();

        // Confirm exact response keys from API documentation.
        $accessToken     = data_get($data, 'access_token');
        $newRefreshToken = data_get($data, 'refresh_token', $refreshToken);

        if (! $accessToken) {
            throw new RuntimeException('India Post refresh response has no access token.');
        }

        Cache::put('indiapost_access_token', $accessToken, now()->addMinutes(50));
        Cache::put('indiapost_refresh_token', $newRefreshToken, now()->addDays(7));

        return $data;
    }

    public function getAccessToken(): string
    {
        $token = Cache::get('indiapost_access_token');

        if (! $token) {
            $this->login();
            $token = Cache::get('indiapost_access_token');
        }

        return $token;
    }
}
