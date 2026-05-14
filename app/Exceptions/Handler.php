<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Auth\Access\AuthorizationException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $e)
    {
        if ($e instanceof NotFoundHttpException) {
            return response()->view('errors.404', [], 404);
        }

        if ($e instanceof AuthorizationException || ($e instanceof HttpException && $e->getStatusCode() === 403)) {
            return response()->view('errors.403', [], 403);
        }

        if ($e instanceof TokenMismatchException) {
            return response()->view('errors.419', [], 419);
        }

        if ($e instanceof HttpException && $e->getStatusCode() === 500) {
            return response()->view('errors.500', [], 500);
        }

        return parent::render($request, $e);
    }
}