<?php

namespace App\Http\Middleware;

use App\Enums\UserStatus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // Login permission disabled: Terminate session and return to login
        if (! $user->canLogin()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => __('Kindly contact administrator, your login is not active.'),
            ]);
        }

        // Inactive or Suspended Users: Terminate session and return to login
        if ($user->status === UserStatus::Inactive || $user->status === UserStatus::Suspended) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => __('Your account is deactivated. Please contact the administrator.'),
            ]);
        }

        // Onboarding Status: Redirect to onboarding form until completed
        if ($user->status === UserStatus::Onboarding) {
            if ($request->routeIs('onboarding', 'onboarding.*', 'logout') || $request->is('livewire/*')) {
                return $next($request);
            }

            return redirect()->route('onboarding');
        }

        // Active Status: Redirect away from onboarding page to dashboard
        if ($request->routeIs('onboarding')) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
