<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class Way2ChatsService
{
    public function sendOtp(string $mobile, string $otp): array
    {
        $apiUrl = config('services.way2chats.url');
        $apiKey = config('services.way2chats.api_key');

        if (empty($apiUrl) || empty($apiKey)) {
            throw new RuntimeException(
                'Way2Chats API configuration is missing.'
            );
        }

        $payload = [
            'to'         => $mobile,
            'phoneNoId'  => config('services.way2chats.phone_no_id'),
            'type'       => 'template',
            'name'       => config('services.way2chats.otp_template'),
            'language'   => 'en',

            'bodyParams' => [
                $otp,
            ],

            'buttons'    => [
                [
                    'type'     => 'button',
                    'sub_type' => 'url',
                    'text'     => $otp,
                ],
            ],
        ];
        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->asJson()
            ->timeout(20)
            ->post($apiUrl, $payload);

        if ($response->failed()) {
            throw new RuntimeException(
                'Way2Chats API error: ' . $response->body()
            );
        }

        return $response->json() ?? [];
    }
}
