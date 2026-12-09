<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NeedEmailVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (config('blind.verify_email_on_login') && !Auth::user()->email_verified_at) {
            return to_route('user.email-not-verified');
        }

        return $next($request);
    }
}
