<?php

namespace App\Domain\Enums;

enum SubscriptionStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Expiring = 'expiring';
    case Frozen = 'frozen';
    case Grace = 'grace';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
}
