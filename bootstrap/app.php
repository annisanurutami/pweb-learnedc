<?php

use App\Exceptions\GagalProses;
use App\Http\Middleware\HarusPeran;
use App\Http\Middleware\WajibLogin;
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
            'akun' => WajibLogin::class,
            'peran' => HarusPeran::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Pelanggaran aturan bisnis: kembali ke halaman sebelumnya dengan pesan galat (toast).
        $exceptions->render(function (GagalProses $e, Request $request) {
            return back()->withInput()->with('notice', [
                'message' => $e->getMessage(),
                'type' => 'error',
                'action' => $e->aksi,
            ]);
        });
    })->create();
