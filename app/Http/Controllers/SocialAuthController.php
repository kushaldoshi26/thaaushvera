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
            return redirect('/profile')->with('error', 'Google login is not configured. Please set your Google OAuth credentials in the .env file.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            $email = $socialUser->getEmail();
            if (!$email || !filter_var($socialUser->user['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                return redirect('/profile')->with('error', 'Google login requires a verified email address.');
            }

            $user = User::where('oauth_provider', 'google')->where('oauth_id', $socialUser->getId())->first();
            if (!$user && User::where('email', $email)->exists()) {
                return redirect('/profile')->with('error', 'Sign in to your existing account and link Google in your profile.');
            }
            if ($user?->is_active === false) {
                return redirect('/profile')->with('error', 'This account is inactive.');
            }
            if (!$user) {
                $user = User::create([
                    'name' => $socialUser->getName() ?: $email,
                    'email' => $email,
                    'password' => Hash::make(Str::random(32)),
                    'oauth_provider' => 'google',
                    'oauth_id' => $socialUser->getId(),
                    'role' => 'user',
                    'is_active' => true,
                ]);
            }
            $user->update(['last_login_at' => now()]);

            Auth::login($user);
            request()->session()->regenerate();
            $this->recordLoginHistory($user->id, 'google');
            
            // Redirect admins to admin panel, users to profile
            if (in_array($user->role, ['admin', 'super_admin'])) {
                return redirect('/admin');
            }
            return redirect('/profile');

        } catch (\Exception $e) {
            return redirect('/profile')->with('error', 'Google login failed. Please try again.');
        }
    }

    public function redirectToFacebook()
    {
        $clientId = config('services.facebook.client_id');
        $clientSecret = config('services.facebook.client_secret');

        if (!$clientId || !$clientSecret || $clientId === 'your-facebook-client-id' || $clientSecret === 'your-facebook-client-secret') {
            \Illuminate\Support\Facades\Log::error('Facebook login attempted but credentials are not configured.');
            return redirect('/profile')->with('error', 'Facebook login is not configured. Please set your Facebook OAuth credentials in the .env file.');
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
                return redirect('/profile')->with('error', 'Facebook login requires email access. Please try again or use Google login.');
            }

            $user = User::where('oauth_provider', 'facebook')->where('oauth_id', $socialUser->getId())->first();
            if (!$user && User::where('email', $email)->exists()) {
                return redirect('/profile')->with('error', 'Sign in to your existing account and link Facebook in your profile.');
            }
            if ($user?->is_active === false) {
                return redirect('/profile')->with('error', 'This account is inactive.');
            }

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
            request()->session()->regenerate();
            $this->recordLoginHistory($user->id, 'facebook');
            return redirect('/profile'); // Changed to dashboard if needed

        } catch (\Exception $e) {
            return redirect('/profile')->with('error', 'Facebook login failed. Please try again.');
        }
    }
}
