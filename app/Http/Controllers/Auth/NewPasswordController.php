<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\RateLimiter;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $ipKey = 'password-reset-ip:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($ipKey, config('ratelimit.ip_rate_limit'))) {
            $seconds = RateLimiter::availableIn($ipKey);
            $minutes = ceil($seconds / 60);
            
            return back()->withErrors([
                'email' => "Too many attempts. Please try again in {$minutes} mins."
            ]);
        }

        $email_hash = hash('sha256', strtolower($request->email));
        $user = User::where('email_hash', $email_hash)->first();

        if (!$user) {
            RateLimiter::hit($ipKey, config('ratelimit.ip_rate_limit_timeout'));
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => trans('passwords.user')]);
        }

        // Validate the token
        if (!Password::broker()->tokenExists($user, $request->token)) {
            RateLimiter::hit($ipKey, config('ratelimit.ip_rate_limit_timeout'));
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => trans('passwords.token')]);
        }

        try {

            // Update the password
            $user->forceFill([
                'password' => Hash::make($request->password),
                'remember_token' => Str::random(60),
            ])->save();

            // Delete the token
            Password::broker()->deleteToken($user);

            RateLimiter::clear($ipKey);
            RateLimiter::clear('password-reset-email:' . strtolower($request->email));

            // Fire the password reset event
            event(new PasswordReset($user));


            return redirect()->route('login')->with('status', trans('passwords.reset'));

        } catch (\Exception $e) {
            \Log::error('Password reset failed: ' . $e->getMessage(), [
                'email_hash' => $email_hash,
                'ip' => $request->ip(),
            ]);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Failed to reset password. Please try again.']);
        }
    }
}
