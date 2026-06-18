<?php

namespace App\Auth;

use App\Models\User;
use App\Services\SpringBootAuthService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Hash;

class SpringBootUserProvider implements UserProvider
{
    protected SpringBootAuthService $authService;

    public function __construct(SpringBootAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function retrieveById($identifier)
    {
        return User::find($identifier);
    }

    public function retrieveByToken($identifier, $token)
    {
        return User::where('id', $identifier)->where('remember_token', $token)->first();
    }

    public function updateRememberToken(Authenticatable $user, $token)
    {
        $user->setRememberToken($token);
        $user->save();
    }

    public function retrieveByCredentials(array $credentials)
    {
        if (empty($credentials) ||
           (count($credentials) === 1 &&
            array_key_exists('password', $credentials))) {
            return null;
        }

        // We specifically look for 'username' as requested
        $username = $credentials['username'] ?? null;
        
        if (!$username) {
            return null;
        }

        // We return a user instance (even if not in DB yet) so validateCredentials can be called
        return User::where('email', $username)->first() ?: new User(['email' => $username]);
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        \Illuminate\Support\Facades\Log::info('Login attempt', ['credentials' => $credentials]);
        $username = $credentials['username'] ?? null;
        $password = $credentials['password'];

        $result = $this->authService->login($username, $password);
        
        \Illuminate\Support\Facades\Log::info('API Login result', ['result' => $result]);

        // API returns {"code":"00","message":"Success","data":{"token":"..."}}
        // The role seems NOT to be in the response body here, 
        // we might need to decode the JWT token itself to get the role if not returned in JSON.
        
        $token = $result['data']['token'] ?? null;

        if ($result && $token) {
            \Illuminate\Support\Facades\Log::info('Login successful, token found');
            
            // Decode JWT to get role (assuming standard JWT structure)
            $role = 'ROLE_CUSTOMER';
            try {
                $payload = explode('.', $token)[1];
                $decoded = json_decode(base64_decode($payload), true);
                $role = $decoded['role'] ?? 'ROLE_CUSTOMER';
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Error decoding JWT', ['error' => $e->getMessage()]);
            }

            // Store token and role in session
            session([
                'spring_boot_token' => $token,
                'user_role' => $role
            ]);
            \Illuminate\Support\Facades\Log::info('Setting user_role in session', ['role' => $role]);

            // Sync user locally
            if (!$user->exists) {
                $user->name = $result['user']['name'] ?? $username;
                $user->email = $username;
                $user->password = Hash::make($password);
                $user->save();
            } else {
                if (isset($result['user']['name'])) {
                    $user->name = $result['user']['name'];
                    $user->save();
                }
            }

            return true;
        }
        
        \Illuminate\Support\Facades\Log::warning('Login failed, no token or result');

        return false;
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false)
    {
        // No-op
    }
}
