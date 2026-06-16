<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class UnAuthenticationException extends Exception
{
    public function __construct(string $message = 'Un Authentication')
    {
        parent::__construct($message);
    }
}
