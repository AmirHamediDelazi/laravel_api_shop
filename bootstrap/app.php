<?php

use App\Http\Controllers\ApiController;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\RelationNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

$apiController = new ApiController();
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) use ($apiController) {
        $exceptions->render(function (ModelNotFoundException $exception) use ($apiController) {
            DB::rollback();
            return $apiController->errorResponse($exception->getMessage(), 404);
        });

        $exceptions->render(function (NotFoundHttpException $exception) use ($apiController) {
            DB::rollback();
            return $apiController->errorResponse($exception->getMessage(), 404);
        });

        $exceptions->render(function (MethodNotAllowedHttpException $exception) use ($apiController) {
            DB::rollback();
            return $apiController->errorResponse($exception->getMessage(), 500);
        });

        $exceptions->render(function (Exception $exception) use ($apiController) {
            DB::rollback();
            return $apiController->errorResponse($exception->getMessage(), 500);
        });

        $exceptions->render(function (Error $exception) use ($apiController) {
            DB::rollback();
            return $apiController->errorResponse($exception->getMessage(), 500);
        });

        $exceptions->render(function (QueryException $exception) use ($apiController) {
            DB::rollback();
            return $apiController->errorResponse($exception->getMessage(), 500);
        });

        $exceptions->render(function (RelationNotFoundException $exception) use ($apiController) {
            DB::rollback();
            return $apiController->errorResponse($exception->getMessage(), 500);
        });

        $exceptions->render(function (Throwable $exception) {
            DB::rollback();
            return $exception->getMessage();
        });
    })->create();
