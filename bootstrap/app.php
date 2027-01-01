<?php

use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'active' => EnsureUserIsActive::class,
        ]); // let routes use ->middleware('permission:view departments eg')

        $middleware->web(append: EnsureUserIsActive::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // The database refused a form: too long, too big, a wrong date or saved twice
        $exceptions->render(function (QueryException $e, Request $request) {
            $refused = in_array($e->getCode(), ['01000', '22001', '22003', '22007', '23000']);

            if (! $refused || $request->isMethodSafe() || $request->is('api/*') || $request->expectsJson()) {
                return null;
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', "This couldn't be saved. A text is too long, a number is too big, or it was saved already.");
        });
    })->create();
