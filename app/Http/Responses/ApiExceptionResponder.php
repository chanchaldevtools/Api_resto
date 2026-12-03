<?php

namespace App\Http\Responses;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

final class ApiExceptionResponder
{
    public static function render(Request $request, Throwable $exception): ?\Illuminate\Http\JsonResponse
    {
        if (! $request->is('api/*') && ! $request->expectsJson()) {
            return null;
        }

        if (
            $exception instanceof AuthenticationException
            || $exception instanceof AuthorizationException
            || $exception instanceof ValidationException
            || $exception instanceof ModelNotFoundException
            || $exception instanceof HttpResponseException
            || ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() < 500)
        ) {
            return null;
        }

        return ApiResponse::code(500);
    }
}
