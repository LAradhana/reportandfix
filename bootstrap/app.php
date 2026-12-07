<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\SetCacheHeaders;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Tamu diarahkan ke halaman masuk. Kiriman formulir dari tamu berarti sesinya berakhir
        // saat formulir masih diisi (SESSION_LIFETIME menit tanpa aktivitas), jadi beri tahu alasannya.
        $middleware->redirectGuestsTo(function (Request $request) {
            if (! $request->isMethod('GET')) {
                session()->flash('error', 'Sesi sudah berakhir. Silakan masuk kembali.');
            }

            return route('login');
        });

        // Halaman tidak disimpan di memori browser: tombol Back setelah logout tidak menampilkan
        // halaman yang butuh login, dan formulir selalu membawa token keamanan (CSRF) yang baru.
        $middleware->web(append: [SetCacheHeaders::using('no_store;private')]);

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // 419 = token formulir kedaluwarsa (halaman lama, atau sesi sudah habis).
        // Ganti halaman "Page Expired" dengan pesan yang jelas dan halaman yang tokennya baru.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if ($response->getStatusCode() !== 419 || $request->expectsJson()) {
                return $response;
            }

            return auth()->check()
                ? back()->with('error', 'Halaman sudah kedaluwarsa, silakan ulangi.')
                : redirect()->route('login')->with('error', 'Sesi sudah berakhir. Silakan masuk kembali.');
        });
    })->create();
