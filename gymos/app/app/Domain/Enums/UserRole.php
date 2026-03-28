<?php

namespace App\Domain\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super-admin';
    case BranchManager = 'branch-manager';
    case Receptionist = 'receptionist';
    case PersonalTrainer = 'personal-trainer';
    case Trainee = 'trainee';
    case GateScanner = 'gate-scanner';
    case ItAdmin = 'it-admin';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::BranchManager => 'Branch Manager',
            self::Receptionist => 'Receptionist',
            self::PersonalTrainer => 'Personal Trainer',
            self::Trainee => 'Member',
            self::GateScanner => 'Gate Scanner',
            self::ItAdmin => 'IT Admin',
        };
    }
}
