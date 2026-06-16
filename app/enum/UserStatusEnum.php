<?php

namespace App\enum;

enum UserStatusEnum:string
{
    use LabelTrait;
    use ValueTrait;

    case REGISTERED = 'REGISTERED';
    case ACTIVATED = 'ACTIVATED';
    case DEACTIVATED = 'DEACTIVATED';

}
