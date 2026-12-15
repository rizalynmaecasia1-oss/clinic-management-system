<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()], // strong password policy
        ]);

        $user = User::create($data); // role defaults to 'patient'
        Auth::login($user);
        $request->session()->regenerate(); // prevent session fixation

        return redirect()->route('appointments.index');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        // Rate limit per email + IP: 5 attempts per minute
        $key = Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            Log::channel('security')->warning('Login rate limit reached', [
                'email' => $credentials['email'], 'ip' => $request->ip(),
            ]);
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors(['email' => "Too many attempts. Try again in {$seconds} seconds."])
                ->onlyInput('email');
        }

        if (Auth::attempt($credentials)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();

            return redirect()->intended(route('appointments.index'));
        }

        RateLimiter::hit($key, 60);
        Log::channel('security')->warning('Failed login attempt', [
            'email' => $credentials['email'], 'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 120),
        ]);

        // Generic message: does not reveal whether the email exists
        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
