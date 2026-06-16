<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Common\Api\Errors\ErrorCode;

class InvalidArgumentException extends Error
{
    public function __construct(
        string $message = '',
        protected string $argument = '',
        public readonly mixed $data = null,
    ) {
        parent::__construct(
            errorCode: SentinelErrorCodeEnum::ErrorTypeBadRequest,
            metadata : [
                'error_code' => ErrorCode::BadRequest->value,
            ],
            message  : $message,
        );
    }

    public function getArgumentName(): string
    {
        return $this->argument;
    }
}
