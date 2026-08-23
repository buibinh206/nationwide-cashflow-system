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
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();
            if ($user && $user->hasRole('Quản trị hệ thống')) {
                return route('admin.dashboard', absolute: false);
            }
            if ($user && $user->hasRole('Giám đốc nguồn vốn')) {
                return route('treasury.dashboard', absolute: false);
            }
            if ($user && $user->hasRole('Giám đốc chi nhánh')) {
                return route('branch.dashboard', absolute: false);
            }
            if ($user && $user->hasRole('Giao dịch viên - Thủ quỹ')) {
                return route('teller.dashboard', absolute: false);
            }
            if ($user && $user->hasRole('Kiểm soát viên - Thanh tra')) {
                return route('auditor.dashboard', absolute: false);
            }
            return route('dashboard', absolute: false);
        });

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
