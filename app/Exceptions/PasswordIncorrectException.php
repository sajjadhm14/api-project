<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

class PasswordIncorrectException extends Exception
{
    public function __construct(
        protected int $user_id,
        protected int $account_id,
    ) {
        parent::__construct();
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getAccountId(): int
    {
        return $this->account_id;
    }
}
