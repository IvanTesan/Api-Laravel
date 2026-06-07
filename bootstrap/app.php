<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\ValidateJsonHeaderContentTipe;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(append: [
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':200,1',
            ValidateJsonHeaderContentTipe::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '500',
                        'title' => 'Database Error',
                        'detail' => 'Error procesando la respuesta. Inténtelo más tarde.'
                    ]
                ]
            ], 500);
        });

        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '404',
                        'title' => 'Resource Not Found',
                        'detail' => 'The requested resource does not exist or could not be found.'
                    ]
                ]
            ], 404);
        });

        $exceptions->render(function (\Illuminate\Validation\ValidationException $exception) {
            return response()->json([
                'errors' => collect($exception->errors())->map(function ($message, $field) {
                    return [
                        'status' => '422',
                        'title'  => 'Validation Error',
                        'details' => $message[0],
                        'source' => [
                            'pointer' => '/data/attributes/' . str_replace('.', '/', $field)
                        ]
                    ];
                })->values()
            ], $exception->status);
        });
    })->create();
