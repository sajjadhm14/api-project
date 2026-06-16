<?php
declare(strict_types=1);

namespace App\Exceptions;

use App\Common\Api\Errors\ErrorCode;

class InvalidNumberCountRequestException extends Error
{
    public function __construct(string $message = '')
    {
        parent::__construct(
            errorCode: SentinelErrorCodeEnum::ErrorTypeValidation,
            metadata : [
                'error_code' => ErrorCode::ValidationError->value,
            ],
            message  : $message,
        );
    }
}
