<?php

namespace App\Enums;

enum OrderStatus: int
{
    case PENDING = 0;

    case ACCEPTED = 1;

    case ARRIVED = 2;

    case PICKUP_USER = 3;

    case PICKOFF_USER = 4;

    case REJECTED = 5;

    case WAITING_LIST = 6;

    case CANCELED = 7;

    // حالات جديدة للداشبورد
    case DRIVER_CONTACTED = 8;

    case DRIVER_UNAVAILABLE = 9;

    case DRIVER_ACCEPTED = 10;

    case ON_THE_WAY = 11;

    case COMPLETED = 12;

    public function label(): string
    {
        return match ($this) {

            self::PENDING => t('Pending'),

            self::ACCEPTED => t('Accepted'),

            self::ARRIVED => t('Arrived'),

            self::PICKUP_USER => t('PickUp User'),

            self::PICKOFF_USER => t('PickOff User'),

            self::REJECTED => t('Rejected'),

            self::WAITING_LIST => t('Waiting List'),

            self::CANCELED => t('Canceled'),

            self::DRIVER_CONTACTED => t('Driver Contacted'),

            self::DRIVER_UNAVAILABLE => t('Driver Unavailable'),

            self::DRIVER_ACCEPTED => t('Driver Accepted'),

            self::ON_THE_WAY => t('On The Way'),

            self::COMPLETED => t('Completed'),
        };
    }

    public function color(): string
    {
        return match ($this) {

            self::PENDING => 'warning',

            self::DRIVER_CONTACTED => 'info',

            self::DRIVER_ACCEPTED => 'primary',

            self::DRIVER_UNAVAILABLE => 'danger',

            self::ON_THE_WAY => 'primary',

            self::COMPLETED => 'success',

            self::WAITING_LIST => 'dark',

            self::CANCELED => 'danger',

            default => 'secondary',
        };
    }

    public static function dashboardStatuses(): array
    {
        return [

            self::PENDING,

            self::DRIVER_CONTACTED,

            self::DRIVER_ACCEPTED,

            self::DRIVER_UNAVAILABLE,

            self::ON_THE_WAY,

            self::COMPLETED,

            self::CANCELED,

            self::REJECTED,
        ];
    }

    public function transitions(): array
    {
        return match ($this) {

            self::PENDING => [
                self::DRIVER_CONTACTED,
                self::CANCELED,
            ],

            self::DRIVER_CONTACTED => [
                self::DRIVER_ACCEPTED,
                self::CANCELED,
            ],

            self::DRIVER_ACCEPTED => [
                self::ON_THE_WAY,
                self::CANCELED,
            ],

            self::ON_THE_WAY => [
                self::COMPLETED,
                self::CANCELED,
            ],

            default => [],
        };
    }
}
