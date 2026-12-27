<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'company.approved' => \App\Http\Middleware\EnsureCompanyApproved::class,
        ]);

        // Unauthenticated users go to the login page of the portal they tried to open.
        $middleware->redirectGuestsTo(function ($request) {
            return match (true) {
                $request->is('admin/*') => route('admin.login'),
                $request->is('company/*') => route('company.login'),
                default => route('candidate.login'),
            };
        });

        $middleware->redirectUsersTo(fn ($request) => route($request->user()->dashboardRoute()));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
