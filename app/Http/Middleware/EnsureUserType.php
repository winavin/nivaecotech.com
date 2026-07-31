<?php

namespace App\Http\Middleware;

use App\Enums\UserType;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$allowedTypes): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Super Admin always has full access
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $userTypeValue = $user->type?->value ?? UserType::Employee->value;

        if (empty($allowedTypes) || in_array($userTypeValue, $allowedTypes, true)) {
            return $next($request);
        }

        abort(403, 'Unauthorized access for your user type.');
    }
}
