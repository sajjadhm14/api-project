<?php

namespace App\UseCase\user;

use App\DTO\CreateUserData;
use App\Exceptions\UsernameExistsException;
use Illuminate\Support\Facades\Cache;

class UserUseCase
{
    public function __construct(
        public readonly UserServiceInterface $userService,
    ){
    }

    public function createUserByMobile(CreateUserData $createUserData): User
    {
        $lock = Cache::lock($this->getLockKey(sprintf('%s:%s:%s', 'register', $data->username, $data->reseller_id ?? 0)), 3);

        if ($lock->get()) {
            defer_destructor(fn() => $lock->release());
            $company = $this->service->create($data);
        }
    }

    private function getLockKey(string $key): string
    {
        return sprintf('locker:user-use-case:%s', $key);
    }
}
