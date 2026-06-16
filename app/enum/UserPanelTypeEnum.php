<?php

namespace App\enum;

enum UserPanelTypeEnum:string
{
    use LabelTrait;
    use ValueTrait;

    case SIMPLE = 'SIMPLE';

    case VIP = 'VIP';
}
