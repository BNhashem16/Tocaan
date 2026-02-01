<?php

namespace App\Exceptions\Handler;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ApiExceptionHandler
{
    public function register(Exceptions $exceptions): void
    {
        $this->handleNotFound($exceptions);
        $this->handleModelNotFound($exceptions);
        $this->handleValidation($exceptions);
        $this->handleAuthentication($exceptions);
        $this->handleAuthorization($exceptions);
        $this->handleMethodNotAllowed($exceptions);
        $this->handleThrottle($exceptions);
        $this->handleQueryException($exceptions);
        $this->handleHttpException($exceptions);
        $this->handleGenericException($exceptions);
    }

    private function handleNotFound(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return $this->errorResponse(
                    message: 'The requested resource was not found.',
                    statusCode: Response::HTTP_NOT_FOUND,
                    errorCode: 'RESOURCE_NOT_FOUND',
                );
            }
        });
    }

    private function handleModelNotFound(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                $model = class_basename($e->getModel());

                return $this->errorResponse(
                    message: "{$model} not found.",
                    statusCode: Response::HTTP_NOT_FOUND,
                    errorCode: 'MODEL_NOT_FOUND',
                    details: ['model' => $model],
                );
            }
        });
    }

    private function handleValidation(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return $this->errorResponse(
                    message: 'The given data was invalid.',
                    statusCode: Response::HTTP_UNPROCESSABLE_ENTITY,
                    errorCode: 'VALIDATION_ERROR',
                    errors: $e->errors(),
                );
            }
        });
    }

    private function handleAuthentication(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return $this->errorResponse(
                    message: 'Unauthenticated. Please login to continue.',
                    statusCode: Response::HTTP_UNAUTHORIZED,
                    errorCode: 'UNAUTHENTICATED',
                );
            }
        });
    }

    private function handleAuthorization(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (AuthorizationException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return $this->errorResponse(
                    message: $e->getMessage() ?: 'You are not authorized to perform this action.',
                    statusCode: Response::HTTP_FORBIDDEN,
                    errorCode: 'UNAUTHORIZED',
                );
            }
        });
    }

    private function handleMethodNotAllowed(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (MethodNotAllowedHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return $this->errorResponse(
                    message: 'The HTTP method is not allowed for this endpoint.',
                    statusCode: Response::HTTP_METHOD_NOT_ALLOWED,
                    errorCode: 'METHOD_NOT_ALLOWED',
                    details: ['allowed_methods' => $e->getHeaders()['Allow'] ?? null],
                );
            }
        });
    }

    private function handleThrottle(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (ThrottleRequestsException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return $this->errorResponse(
                    message: 'Too many requests. Please slow down.',
                    statusCode: Response::HTTP_TOO_MANY_REQUESTS,
                    errorCode: 'RATE_LIMIT_EXCEEDED',
                    details: [
                        'retry_after' => $e->getHeaders()['Retry-After'] ?? null,
                    ],
                );
            }
        });
    }

    private function handleQueryException(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (QueryException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                $message = app()->environment('production')
                    ? 'A database error occurred.'
                    : $e->getMessage();

                return $this->errorResponse(
                    message: $message,
                    statusCode: Response::HTTP_INTERNAL_SERVER_ERROR,
                    errorCode: 'DATABASE_ERROR',
                );
            }
        });
    }

    private function handleHttpException(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (HttpException $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                return $this->errorResponse(
                    message: $e->getMessage() ?: Response::$statusTexts[$e->getStatusCode()] ?? 'Error',
                    statusCode: $e->getStatusCode(),
                    errorCode: $this->getErrorCodeFromStatusCode($e->getStatusCode()),
                );
            }
        });
    }

    private function handleGenericException(Exceptions $exceptions): void
    {
        $exceptions->renderable(function (Throwable $e, Request $request) {
            if ($request->is('api/*') || $request->wantsJson()) {
                $message = app()->environment('production')
                    ? 'An unexpected error occurred. Please try again later.'
                    : $e->getMessage();

                $details = app()->environment('production')
                    ? null
                    : [
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                    ];

                return $this->errorResponse(
                    message: $message,
                    statusCode: Response::HTTP_INTERNAL_SERVER_ERROR,
                    errorCode: 'INTERNAL_SERVER_ERROR',
                    details: $details,
                );
            }
        });
    }

    /**
     * @param  array<string, mixed>|null  $errors
     * @param  array<string, mixed>|null  $details
     */
    private function errorResponse(
        string $message,
        int $statusCode,
        string $errorCode,
        ?array $errors = null,
        ?array $details = null,
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
            'error_code' => $errorCode,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        if ($details !== null) {
            $response['details'] = $details;
        }

        return response()->json($response, $statusCode);
    }

    private function getErrorCodeFromStatusCode(int $statusCode): string
    {
        return match ($statusCode) {
            400 => 'BAD_REQUEST',
            401 => 'UNAUTHENTICATED',
            403 => 'UNAUTHORIZED',
            404 => 'NOT_FOUND',
            405 => 'METHOD_NOT_ALLOWED',
            408 => 'REQUEST_TIMEOUT',
            409 => 'CONFLICT',
            410 => 'GONE',
            413 => 'PAYLOAD_TOO_LARGE',
            415 => 'UNSUPPORTED_MEDIA_TYPE',
            422 => 'UNPROCESSABLE_ENTITY',
            429 => 'RATE_LIMIT_EXCEEDED',
            500 => 'INTERNAL_SERVER_ERROR',
            502 => 'BAD_GATEWAY',
            503 => 'SERVICE_UNAVAILABLE',
            504 => 'GATEWAY_TIMEOUT',
            default => 'HTTP_ERROR',
        };
    }
}
