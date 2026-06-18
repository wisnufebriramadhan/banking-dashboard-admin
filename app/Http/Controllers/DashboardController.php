<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $response = Http::withToken(session('spring_boot_token'))
            ->get(config('services.springboot.url') . '/admin/summary');
        
        $data = $response->successful() ? $response->json('data', []) : [];
        
        $totalAccounts = $data['totalAccounts'] ?? 0;
        $totalBranches = $data['totalBranches'] ?? 0;
        $totalTransactions = $data['totalTransactions'] ?? 0;
        $totalAdmins = $data['totalAdmins'] ?? 0;
        $pendingApprovals = 0; // Not implemented yet in backend

        // Fetch recent transactions for the dashboard
        $txResponse = Http::withToken(session('spring_boot_token'))
            ->get(config('services.springboot.url') . '/admin/transactions');
        $allTransactions = $txResponse->successful() ? $txResponse->json('data', []) : [];
        $recentTransactions = array_slice($allTransactions, 0, 5);
        
        return view('admin.dashboard', compact(
            'totalAccounts', 
            'totalBranches', 
            'totalTransactions', 
            'totalAdmins',
            'pendingApprovals',
            'recentTransactions'
        ));
    }
}
