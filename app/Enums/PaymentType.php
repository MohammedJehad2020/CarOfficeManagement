<?php

namespace App\Enums;

enum PaymentType:int
{
    case CASH = 1;

    case APP = 2;

    public function label(): string
    {
        return match($this){

            self::CASH => t('Cash'),

            self::APP => t('App'),
        };
    }
}