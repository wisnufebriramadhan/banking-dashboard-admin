<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Sushi\Sushi;

class Account extends Model
{
    use Sushi;

    protected $fillable = [
        'id', 
        'accountNumber', 
        'name', 
        'balance', 
        'branchCode', 
        'type', 
        'status'
    ];

    public function getRows()
    {
        $token = session('spring_boot_token');
        
        if (!$token) {
            return [];
        }

        $response = Http::withToken($token)
            ->get(config('services.springboot.url') . '/admin/accounts');

        if ($response->successful()) {
            $data = $response->json('data', []);
            
            // Map data to a strictly flat structure (scalars only)
            return array_map(function ($item) {
                return [
                    'id' => $item['id'] ?? null,
                    'accountNumber' => $item['accountNumber'] ?? null,
                    'accountHolderName' => $item['accountHolderName'] ?? null, // Match JSON field name
                    'balance' => (float) ($item['balance'] ?? 0),
                    // 'branch' is an object, extract only needed string/int
                    'branchCode' => $item['branch']['branchCode'] ?? null,
                    'branchName' => $item['branch']['name'] ?? null,
                    'type' => $item['type'] ?? null, // Ensure this exists in your API
                    'status' => $item['status'] ?? null, // Ensure this exists in your API
                    'createdAt' => $item['createdAt'] ?? null,
                ];
            }, $data);
        }

        return [];
    }}
