<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request): string {
            if ($request->is('admin*')) {
                $request->session()->flash('error', 'Akses ditolak. Anda harus masuk sebagai Administrator Yonik Chocolate untuk mengakses halaman ini.');

                return route('admin.login');
            }

            return route('login');
        });

        $middleware->redirectUsersTo(function (Request $request): string {
            return $request->user()?->peran === 'admin'
                ? route('admin.dashboard')
                : route('beranda');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
