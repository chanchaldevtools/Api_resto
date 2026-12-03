<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiExceptionResponder;
use Closure;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ApiExceptionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            return $next($request);
        } catch (Throwable $exception) {
            $handler = app(ExceptionHandler::class);
            $handler->report($exception);

            $response = ApiExceptionResponder::render($request, $exception);

            if ($response !== null) {
                return $response;
            }

            return $handler->render($request, $exception);
        }
    }
}
