<?php
declare(strict_types=1);

namespace App\Exceptions;

use App\Common\Api\Errors\ErrorCode;

class InActiveHeadNumberException extends Error
{
    public function __construct(string|null $message = null)
    {
        parent::__construct(
            errorCode: SentinelErrorCodeEnum::ErrorTypeBadRequest,
            metadata : [
                'error_code' => ErrorCode::BadRequest->value,
            ],
            message  : $message ?? 'خط غیر فعال می باشد',
        );
    }
}
