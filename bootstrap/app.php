<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => EnsureUserIsAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // An upload bigger than PHP's post_max_size is rejected before the request reaches
        // the form, so show the admin a clear Arabic page instead of a blank 413.
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            if ($request->is('admin/*')) {
                $back = $request->headers->get('referer') ?: url('/admin/books');

                return response()->view('admin.errors.upload-too-large', ['back' => $back], 413);
            }
        });
    })->create();
