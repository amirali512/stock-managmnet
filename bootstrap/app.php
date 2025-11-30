<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register Spatie Permission middleware
        $middleware->alias([
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Log 404 errors with detailed information
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            $user = Auth::check() ? Auth::user() : null;
            $logData = [
                'url' => $request->fullUrl(),
                'path' => $request->path(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referer' => $request->header('referer') ?? 'Direct/Bookmark',
                'timestamp' => now()->toDateTimeString(),
            ];

            if ($user) {
                $logData['user'] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
                ];
            } else {
                $logData['user'] = 'Not authenticated';
            }

            // Log the 404 error with context
            Log::warning('404 Not Found', $logData);

            // Return the default 404 response (you can customize this)
            return null;
        });

        // Log 403 (Forbidden) errors - likely permission issues
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            $user = Auth::check() ? Auth::user() : null;
            $logData = [
                'url' => $request->fullUrl(),
                'path' => $request->path(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referer' => $request->header('referer') ?? 'Direct/Bookmark',
                'timestamp' => now()->toDateTimeString(),
                'error_type' => '403 Forbidden - Permission Denied',
            ];

            if ($user) {
                $logData['user'] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'permissions' => $user->getAllPermissions()->pluck('name')->toArray(),
                    'roles' => $user->getRoleNames()->toArray(),
                ];
            } else {
                $logData['user'] = 'Not authenticated';
            }

            // Log the 403 error with context
            Log::warning('403 Forbidden - Permission Denied', $logData);

            // Return the default 403 response
            return null;
        });
    })->create();
