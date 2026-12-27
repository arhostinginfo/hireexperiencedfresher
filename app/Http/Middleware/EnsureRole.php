<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Role-based access: route middleware "role:candidate", "role:company" or "role:admin". */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route(in_array('admin', $roles) ? 'admin.login' : (in_array('company', $roles) ? 'company.login' : 'candidate.login'));
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('home')->with('error', 'Your account has been deactivated. Please contact the administrator.');
        }

        abort_unless(in_array($user->role, $roles, true), 403, 'You do not have access to this area.');

        return $next($request);
    }
}
