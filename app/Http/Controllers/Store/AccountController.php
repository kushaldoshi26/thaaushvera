<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Traits\RecordsLoginHistory;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/** Sign in, sign up, password reset and the customer's account page. */
class AccountController extends Controller
{
    use RecordsLoginHistory;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (!Auth::attempt(['email' => strtolower($data['email']), 'password' => $data['password']], $request->boolean('remember'))
            && !Auth::attempt($data, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email or password is incorrect.']);
        }

        $user = Auth::user();
        $isAdmin = in_array($user->role, ['admin', 'super_admin'], true);

        if ($isAdmin && $user->is_active === false) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'This account is deactivated.']);
        }

        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        $this->recordLoginHistory($user->id, 'email');

        return redirect()->intended($isAdmin ? route('admin.dashboard') : route('account'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $data['email'] = strtolower($data['email']);

        $user = User::create($data + ['role' => 'user']);
        Auth::login($user);
        $request->session()->regenerate();
        $this->recordLoginHistory($user->id, 'email');

        return redirect()->intended(route('account'))->with('status', 'Welcome to Aushvera!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendCode(Request $request)
    {
        $email = strtolower($request->validate(['email' => 'required|email'])['email']);

        if (User::where('email', $email)->exists()) {
            $code = (string) random_int(100000, 999999);
            Cache::put("reset:{$email}", ['code' => Hash::make($code), 'tries' => 0], now()->addMinutes(15));
            try {
                Mail::to($email)->send(new OtpMail($code, 'reset'));
            } catch (\Throwable $e) {
                Log::error('Password reset mail failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('password.reset', ['email' => $email])
            ->with('status', 'If that email has an account, we have sent a 6-digit code to it.');
    }

    public function showReset(Request $request)
    {
        return view('auth.reset', ['email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $key = 'reset:' . strtolower($data['email']);
        $entry = Cache::get($key);
        $user = User::whereRaw('LOWER(email) = ?', [strtolower($data['email'])])->first();

        if (!$entry || !$user || $entry['tries'] >= 5 || !Hash::check($data['code'], $entry['code'])) {
            if ($entry) {
                $entry['tries']++;
                Cache::put($key, $entry, now()->addMinutes(15));
            }
            throw ValidationException::withMessages(['code' => 'The code is wrong or has expired.']);
        }

        $user->update(['password' => $data['password']]);
        $user->tokens()->delete();
        Cache::forget($key);

        return redirect()->route('login')->with('status', 'Password changed. Please sign in.');
    }

    public function account(Request $request)
    {
        return view('frontend.account', [
            'user' => $request->user(),
            'orders' => $request->user()->orders()->with('items.product')->latest()->get(),
        ]);
    }

    public function update(Request $request)
    {
        $request->user()->update($request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|digits:6',
        ]));

        return back()->with('status', 'Profile saved.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Password changed.');
    }
}
