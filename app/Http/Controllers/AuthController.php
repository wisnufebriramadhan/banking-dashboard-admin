<?php

namespace App\Http\Controllers;

use App\Services\SpringBootAuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request, SpringBootAuthService $authService) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $result = $authService->login($credentials['username'], $credentials['password']);

        if ($result && isset($result['data']['token'])) {
            $token = $result['data']['token'];
            
            // Decode JWT to get role (reuse logic)
            $payload = explode('.', $token)[1];
            $decoded = json_decode(base64_decode($payload), true);
            $role = $decoded['role'] ?? 'ROLE_CUSTOMER';

            session([
                'spring_boot_token' => $token,
                'user_role' => $role
            ]);
            
            return redirect('/admin/dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials']);
    }

    public function logout() {
        session()->forget(['spring_boot_token', 'user_role']);
        return redirect('/login');
    }
}
