<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function __construct()
    {
        if (session('user_role') !== 'ROLE_SUPER_ADMIN') {
            abort(403, 'Unauthorized action.');
        }
    }

    public function showRegister()
    {
        $response = Http::withToken(session('spring_boot_token'))
            ->get(config('services.springboot.url') . '/admin/branches');
        $branches = $response->successful() ? $response->json('data', []) : [];
        return view('admin.register-admin', compact('branches'));
    }

    public function register(Request $request)
    {
        $response = Http::withToken(session('spring_boot_token'))
            ->post(config('services.springboot.url') . '/admin/register-admin', $request->all());

        if ($response->successful()) {
            return redirect('/admin/dashboard')->with('success', 'Admin registered successfully');
        }
        return back()->with('error', 'Registration failed');
    }
}
