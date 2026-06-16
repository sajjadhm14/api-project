<?php
declare(strict_types=1);

namespace App\Exceptions;

use App\Common\Api\Errors\ErrorCode;

class DataNotFoundException extends Error
{
    public function __construct(string|null $message = null)
    {
        parent::__construct(
            errorCode: SentinelErrorCodeEnum::ErrorTypeNotFound,
            metadata : [
                'error_code' => ErrorCode::NotFound,
            ],
            message  : $message ?? 'دیتای مورد نظر یافت نشد',
        );
    }
}
