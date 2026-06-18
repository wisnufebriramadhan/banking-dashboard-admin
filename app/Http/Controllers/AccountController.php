<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AccountController extends Controller
{
    public function index()
    {
        $accountModel = new Account();
        $accounts = $accountModel->getRows();
        return view('admin.accounts.index', compact('accounts'));
    }

    public function updateStatus(Request $request, $accountNumber)
    {
        $token = session('spring_boot_token');
        $status = $request->input('status');

        $response = Http::withToken($token)
            ->put(config('services.springboot.url') . "/admin/accounts/{$accountNumber}/status", [
                'status' => $status
            ]);

        if ($response->successful()) {
            return redirect()->back()->with('success', "Account {$accountNumber} status updated to {$status}");
        }

        return redirect()->back()->with('error', "Failed to update account status");
    }
}
