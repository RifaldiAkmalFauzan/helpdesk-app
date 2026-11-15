<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case ItStaff = 'it_staff';
    case GaStaff = 'ga_staff';
    case User = 'user';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::ItStaff => 'IT Staff',
            self::GaStaff => 'GA Staff',
            self::User => 'User',
        };
    }
}
