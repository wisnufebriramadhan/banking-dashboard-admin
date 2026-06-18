<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TransactionController extends Controller
{
    public function index()
    {
        $response = Http::withToken(session('spring_boot_token'))
            ->get(config('services.springboot.url') . '/admin/transactions');
        
        $transactions = $response->successful() ? $response->json('data', []) : [];
        
        return view('admin.transactions.index', compact('transactions'));
    }
}
