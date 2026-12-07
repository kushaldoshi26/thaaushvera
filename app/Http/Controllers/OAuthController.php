<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OAuthController extends Controller
{
    /**
     * Link an OAuth account to the authenticated user
     */
    public function linkOAuthAccount(Request $request)
    {
        $request->validate([
            'provider' => 'required|string|in:facebook',
            'token' => 'required|string',
        ]);

        try {
            $socialUser = \Laravel\Socialite\Facades\Socialite::driver($request->provider)->userFromToken($request->token);
        } catch (\Exception $e) {
            Log::warning('OAuth link token validation failed.');
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify social token'
            ], 401);
        }

        $user = $request->user();
        if ($user->is_active === false || !$socialUser->getId()
            || strcasecmp($user->email, (string) $socialUser->getEmail()) !== 0) {
            return response()->json(['success' => false, 'message' => 'Use the same email as your active account.'], 403);
        }
        if (User::where('oauth_provider', $request->provider)->where('oauth_id', $socialUser->getId())
            ->whereKeyNot($user->getKey())->exists()) {
            return response()->json(['success' => false, 'message' => 'This social account is already linked.'], 409);
        }
        $user->update([
            'oauth_provider' => $request->provider,
            'oauth_id' => $socialUser->getId(),
        ]);

        return response()->json([
            'success' => true,
            'message' => ucfirst($request->provider) . ' account linked successfully'
        ]);
    }

    /**
     * Unlink an OAuth account from the authenticated user
     */
    public function unlinkOAuthAccount(Request $request)
    {
        $request->validate([
            'provider' => 'required|string|in:google,facebook',
        ]);

        $user = $request->user();
        
        if ($user->oauth_provider !== $request->provider) {
            return response()->json([
                'success' => false,
                'message' => 'This provider is not linked to your account'
            ], 400);
        }

        $user->update([
            'oauth_provider' => null,
            'oauth_id' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => ucfirst($request->provider) . ' account unlinked successfully'
        ]);
    }

    /**
     * Get connected OAuth providers for authenticated user
     */
    public function getConnectedProviders(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'google' => $user->oauth_provider === 'google',
                'facebook' => $user->oauth_provider === 'facebook',
            ]
        ]);
    }

}
