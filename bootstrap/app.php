<?php

use App\Http\Middleware\EnsureUserIsNotBlocked;
use Illuminate\Cache\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: function (Application $app): void {
            $rateLimiter = $app->make(RateLimiter::class);

            $rateLimiter->for('uploads', fn (Request $request): Limit => Limit::perMinute(10)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('reports', fn (Request $request): Limit => Limit::perMinute(5)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('cv-download', fn (Request $request): Limit => Limit::perMinute(30)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('search', fn (Request $request): Limit => Limit::perMinute(60)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('verification', fn (Request $request): Limit => Limit::perMinute(3)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('messages', fn (Request $request): Limit => Limit::perMinute(30)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('calls', fn (Request $request): Limit => Limit::perMinute(6)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('quiz-submit', fn (Request $request): Limit => Limit::perMinute(10)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('learning-import', fn (Request $request): Limit => Limit::perMinute(10)
                ->by($request->user()?->id ?: $request->ip()));

            $rateLimiter->for('register', fn (Request $request): Limit => Limit::perMinute(5)
                ->by($request->ip()));

            $rateLimiter->for('login', fn (Request $request): Limit => Limit::perMinute(10)
                ->by($request->ip()));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [EnsureUserIsNotBlocked::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
