<?php

namespace Modules\Product\Enums;

use App\Enums\EnumHelperTrait;

enum DepartmentsNameEnum
{
    use EnumHelperTrait;
    case FINANCIAL;
    case PRODUCT;
    case TECHNICAL;
    case GENERAL;
}
