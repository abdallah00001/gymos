<?php

namespace App\Domain\Enums;

enum UserType: string
{
    case Staff = 'staff';
    case Trainer = 'trainer';
    case Member = 'member';
}
