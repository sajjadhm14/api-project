<?php
declare(strict_types=1);

namespace App\Exceptions;

use App\Domains\VerificationCode;

class VerifyCodeGeneratedBeforeException extends \Exception
{
    public function __construct(protected VerificationCode $verificationCode)
    {
        parent::__construct();
    }

    public function getVerificationCode(): VerificationCode
    {
        return $this->verificationCode;
    }
}
