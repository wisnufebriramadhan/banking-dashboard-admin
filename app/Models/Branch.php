<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Sushi\Sushi;

class Branch extends Model
{
    use Sushi;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['id', 'name', 'code'];

    public function getRows()
    {
        $token = session('spring_boot_token');
        
        if (!$token) {
            return [];
        }

        $response = Http::withToken($token)
            ->get(config('services.springboot.url') . '/admin/branches');

        if ($response->successful()) {
            $data = $response->json('data', []);
            
            // Map data to flat structure
            return array_map(function ($item) {
                return [
                    'id' => $item['id'] ?? null,
                    'name' => $item['name'] ?? null,
                    'code' => $item['branchCode'] ?? null,
                ];
            }, $data);
        }

        return [];
    }
}
