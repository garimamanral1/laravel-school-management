<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticatedRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            $user = Auth::user();

            if ($user->role == 'super_admin') {
                return redirect()->route('super.admin.dashboard');
            }

            if ($user->role == 'center_admin') {
                return redirect()->route('center.admin.dashboard');
            }

            if ($user->role == 'customer') {
                return redirect()->route('customer.dashboard');
            }
        }

        return $next($request);
    }
}
