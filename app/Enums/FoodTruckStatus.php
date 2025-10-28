<?php

namespace App\Enums;

enum FoodTruckStatus: int
{
    case INACTIVE = 0;
    case ACTIVE = 1;
    case BLOCKED = 2;
    case SUSPEND = 3;
    case DELETED = 4;
    case PENDING = 5;
    case TEMPORARYSUSPEND = 6;
}
