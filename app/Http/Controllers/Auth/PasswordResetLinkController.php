<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Illuminate\Support\Facades\RateLimiter;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $emailKey = 'password-reset-email:' . strtolower($request->email);
        
        if (RateLimiter::tooManyAttempts($emailKey, config('ratelimit.email_rate_limit'))) {
            $seconds = RateLimiter::availableIn($emailKey);
            $h = intdiv($seconds, 3600);
            $m = intdiv($seconds % 3600, 60);
            
            return back()->withErrors([
                'email' => 'Too many attempts. Please try again in ' . trim(($h ? "$h hour(s) " : '') . ($m ? "$m minute(s)" : ''))
            ]);
        }

        $email_hash = hash('sha256', strtolower($request->email));
        $user = User::where('email_hash', $email_hash)->first();

        if (!$user) {
            RateLimiter::hit($emailKey, config('ratelimit.email_rate_limit_timeout'));
            return back()->withErrors(['email' => trans('passwords.user')]);
        }

        try {
            // Create token and send notification directly
            $token = Password::broker()->createToken($user);
            $user->sendPasswordResetNotification($token);

            RateLimiter::hit($emailKey, config('ratelimit.email_rate_limit_timeout'));

            return back()->with('status', trans('passwords.sent'));
        } catch (\Exception $e) {
            \Log::error('Password reset failed: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Unable to send reset link. Please try again.']);
        }

    }
}
