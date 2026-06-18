<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuditController extends Controller
{
    public function index()
    {
        if (session('user_role') !== 'ROLE_SUPER_ADMIN') {
            abort(403);
        }

        $response = Http::withToken(session('spring_boot_token'))
            ->get(config('services.springboot.url') . '/admin/audit-logs');
        
        $logs = $response->successful() ? $response->json('data', []) : [];
        
        return view('admin.audit.index', compact('logs'));
    }

    public function admins()
    {
        if (session('user_role') !== 'ROLE_SUPER_ADMIN') {
            abort(403);
        }

        $response = Http::withToken(session('spring_boot_token'))
            ->get(config('services.springboot.url') . '/admin/branch-admins');
        
        $admins = $response->successful() ? $response->json('data', []) : [];
        
        return view('admin.admins.index', compact('admins'));
    }
}
