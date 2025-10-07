<?php

use App\Http\Middleware\AdminMidleware;
use App\Http\Middleware\PetugasMiddleware;
use App\Http\Middleware\UserMidleware;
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
            'admin' => AdminMidleware::class, //contoh penggunaan route "Route::get('/index/admin')->middleware(['auth','admin'])"
            'petugas' => PetugasMiddleware::class,
            'user' => UserMidleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
