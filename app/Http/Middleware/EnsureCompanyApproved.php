<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Job posting and candidate search are available once the admin approves the company profile. */
class EnsureCompanyApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $company = $request->user()?->company;

        if (! $company || ! $company->isApproved()) {
            return redirect()->route('company.dashboard')
                ->with('error', 'This feature is available after the administrator approves your company profile.');
        }

        return $next($request);
    }
}
