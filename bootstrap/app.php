<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Http\Middleware\ForceJsonResponse;
use App\Http\Middleware\AppLanguageMiddleware;
use App\Http\Middleware\CheckAbilities;
use App\Http\Middleware\CheckForAnyAbility;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->statefulApi();
        $middleware->append([
            ForceJsonResponse::class,
            AppLanguageMiddleware::class,
        ]);
        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Resource not found',
                    'error' => $e->getMessage(),
                ], Response::HTTP_NOT_FOUND);
            }
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->wantsJson() && $e->getCode() === Response::HTTP_INTERNAL_SERVER_ERROR) {
                return response()->json([
                    'message' => 'An unknown error occured. Please try again later',
                    'error' => 'Something went wrong somewhere, please try again later',
                ], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        });
    })->create();
