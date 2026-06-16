<?php

namespace App\DTO;

class CreateUserData
{
    public function __construct(
        public readonly string $mobile,
    )
    {
    }

}
