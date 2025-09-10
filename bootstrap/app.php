<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'api/v1',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function(Throwable $e, $request){
           // if it is not api request
            if (! $request->expectsJson()) {
                return null; // Let Laravel handle
            }
            // anything below here wants json
            if ($e instanceof ValidationException) {
                return response()->json([
                    "success" => false,
                    "message" => $e->getMessage(),
                    "error" => $e->errors()
                ], 422);
            }

            logger()->error("An error occurred: ", ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later. If the problem persists, contact customer support.',
                'error' => config('app.debug') ? $e->getMessage() : "Something went wrong. Our team has been notified of the error."
            ], 500);
        });

    })->create();
