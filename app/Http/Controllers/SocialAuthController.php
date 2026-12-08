<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Http\Traits\RecordsLoginHistory;

class SocialAuthController extends Controller
{
    use RecordsLoginHistory;

    public function redirectToGoogle()
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (!$clientId || !$clientSecret || $clientId === 'your-google-client-id' || $clientSecret === 'your-google-client-secret') {
            \Illuminate\Support\Facades\Log::error('Google login attempted but credentials are not configured.');
            return redirect()->route('login')->with('error', 'Google login is not configured. Please use email and password.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                // Auto-assign super_admin role to main admin email
                $role = ($socialUser->getEmail() === 'kushaldoshi26@gmail.com') ? 'super_admin' : 'user';
                
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'password' => Hash::make(Str::random(16)),
                    'oauth_provider' => 'google',
                    'oauth_id' => $socialUser->getId(),
                    'role' => $role,
                    'is_active' => true,
                    'is_deletable' => ($socialUser->getEmail() === 'kushaldoshi26@gmail.com') ? false : true,
                    'last_login_at' => now(),
                ]);

                // Initialize cart for the new user
                try { $user->cart()->create(); } catch (\Exception $e) {}
            } else {
                $updateData = [
                    'oauth_provider' => 'google',
                    'oauth_id' => $socialUser->getId(),
                    'last_login_at' => now(),
                ];
                
                // Ensure main admin always has super_admin role
                if ($user->email === 'kushaldoshi26@gmail.com' && $user->role !== 'super_admin') {
                    $updateData['role'] = 'super_admin';
                    $updateData['is_deletable'] = false;
                }
                
                $user->update($updateData);
            }

            Auth::login($user);
            $this->recordLoginHistory($user->id, 'google');
            
            // Redirect admins to admin panel, users to profile
            if (in_array($user->role, ['admin', 'super_admin'])) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->intended(route('account'));

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Google callback error: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            return redirect()->route('login')->with('error', 'Google login failed. Please try again.');
        }
    }

    public function redirectToFacebook()
    {
        $clientId = config('services.facebook.client_id');
        $clientSecret = config('services.facebook.client_secret');

        if (!$clientId || !$clientSecret || $clientId === 'your-facebook-client-id' || $clientSecret === 'your-facebook-client-secret') {
            \Illuminate\Support\Facades\Log::error('Facebook login attempted but credentials are not configured.');
            return redirect()->route('login')->with('error', 'Facebook login is not configured. Please use email and password.');
        }

        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $socialUser = Socialite::driver('facebook')->user();

            // Handle case where Facebook might not provide email
            $email = $socialUser->getEmail();
            if (!$email) {
                return redirect()->route('login')->with('error', 'Facebook login requires email access. Please try again or use Google login.');
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $email,
                    'password' => Hash::make(Str::random(16)),
                    'oauth_provider' => 'facebook',
                    'oauth_id' => $socialUser->getId(),
                    'role' => 'user',
                    'is_active' => true,
                    'last_login_at' => now(),
                ]);

                // Initialize cart for the new user
                $user->cart()->create();
            } else {
                $user->update([
                    'oauth_provider' => 'facebook',
                    'oauth_id' => $socialUser->getId(),
                    'last_login_at' => now(),
                ]);
            }

            Auth::login($user);
            $this->recordLoginHistory($user->id, 'facebook');
            return redirect()->intended(in_array($user->role, ['admin', 'super_admin']) ? route('admin.dashboard') : route('account'));

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Facebook callback error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Facebook login failed. Please try again.');
        }
    }
}
