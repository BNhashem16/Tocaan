<?php

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;

class InvalidCredentialsException extends BusinessException
{
    protected string $errorCode = 'INVALID_CREDENTIALS';

    protected int $statusCode = Response::HTTP_UNAUTHORIZED;

    public function __construct()
    {
        parent::__construct('The provided credentials are incorrect.');
    }
}
