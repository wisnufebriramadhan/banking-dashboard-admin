<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

Artisan::command('debug:accounts', function () {
    $response = Http::post('https://dev.wisnufebri.cloud/api/v1/auth/login', [
        'username' => 'wisnufebri',
        'password' => '123456'
    ]);
    $token = $response->json('data.token');
    
    $response = Http::withToken($token)->get('https://dev.wisnufebri.cloud/api/v1/admin/accounts');
    $this->info('Response body: ' . $response->body());
});

