<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SpringBootAuthService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.springboot.url', 'https://dev.wisnufebri.cloud/api/v1');
    }

    public function login(string $username, string $password): ?array
    {
        Log::info('Attempting login to Spring Boot API', ['url' => $this->baseUrl . '/auth/login', 'username' => $username]);
        try {
            $response = Http::post("{$this->baseUrl}/auth/login", [
                'username' => $username,
                'password' => $password,
            ]);

            if ($response->successful()) {
                Log::info('Spring Boot login successful');
                return $response->json();
            }

            Log::error('Spring Boot login failed', [
                'username' => $username,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('Spring Boot login exception', [
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }

    public function getUserInfo(string $token): ?array
    {
        try {
            $response = Http::withToken($token)->get("{$this->baseUrl}/auth/me");

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('Spring Boot get user info exception', [
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }
}
