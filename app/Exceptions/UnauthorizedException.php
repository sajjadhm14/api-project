<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Common\Api\Errors\AppException;
use App\Common\Api\Errors\ErrorCode;
use Symfony\Component\HttpFoundation\Response;

class UnauthorizedException extends AppException
{
    public function __construct()
    {
        parent::__construct(ErrorCode::Unauthorized);
        $this->withHttpCode(Response::HTTP_UNAUTHORIZED)->withoutLogging();
    }
}
