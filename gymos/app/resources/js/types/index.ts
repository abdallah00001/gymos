// ============================================================
// GymOS Shared TypeScript Types
// ============================================================

// --- Enums ---

export type UserRole =
    | 'super-admin'
    | 'branch-manager'
    | 'receptionist'
    | 'personal-trainer'
    | 'trainee'
    | 'gate-scanner'
    | 'it-admin';

export type SubscriptionStatus =
    | 'pending'
    | 'active'
    | 'expiring'
    | 'frozen'
    | 'grace'
    | 'expired'
    | 'cancelled';

export type LeadPipelineStage =
    | 'new'
    | 'contacted'
    | 'trial_scheduled'
    | 'trial_completed'
    | 'offer_made'
    | 'enrolled'
    | 'lost';

export type LeadSource =
    | 'walk-in'
    | 'instagram'
    | 'facebook'
    | 'google'
    | 'referral'
    | 'event'
    | 'corporate'
    | 'other';

export type CheckInMethod = 'qr' | 'manual' | 'staff_override' | 'class';

export type LoyaltyTier = 'bronze' | 'silver' | 'gold' | 'platinum';

export type LoyaltyTransactionType =
    | 'earn'
    | 'redeem'
    | 'expire'
    | 'admin_award'
    | 'admin_deduct';

export type FitnessExperience = 'beginner' | 'intermediate' | 'advanced';

export type EmploymentType = 'full-time' | 'part-time' | 'contractor';

export type PackageTier = 'basic' | 'premium' | 'elite' | 'custom';

export type PromoCodeDiscountType = 'PERCENTAGE' | 'FIXED_AMOUNT';

export type PromoCodeStatus =
    | 'draft'
    | 'active'
    | 'paused'
    | 'exhausted'
    | 'expired'
    | 'revoked';

export type ClassBookingStatus =
    | 'confirmed'
    | 'waitlist'
    | 'cancelled'
    | 'attended'
    | 'no_show';

// --- Bilingual ---

export interface BilingualText {
    en: string;
    ar: string;
}

// --- Core Entities ---

export interface Gym {
    id: string;
    name: BilingualText;
    slug: string;
    logo_path: string | null;
    settings: GymSettings;
    is_active: boolean;
    created_at: string;
}

export interface GymSettings {
    timezone: string;
    currency: string;
    locale: string;
    qr_refresh_time: string;
    grace_period_days: number;
    check_in_rules: Record<string, unknown>;
    feature_flags: Record<string, boolean>;
}

export interface Branch {
    id: string;
    gym_id: string;
    name: BilingualText;
    address: BranchAddress;
    phone: string;
    settings: BranchSettings;
    manager_id: string | null;
    is_active: boolean;
}

export interface BranchAddress {
    line1: string;
    city: string;
    lat: number;
    lng: number;
}

export interface BranchSettings {
    operating_hours: Record<string, { open: string; close: string }>;
    capacity: number;
    check_in_rules: Record<string, unknown>;
}

export interface User {
    id: string;
    gym_id: string;
    type: 'staff' | 'trainer' | 'member';
    name: BilingualText;
    email: string;
    phone: string;
    avatar_path: string | null;
    locale: 'en' | 'ar';
    is_active: boolean;
    roles: string[];
    permissions: string[];
    current_branch_id: string | null;
}

export interface Member {
    id: string;
    user_id: string;
    gym_id: string;
    branch_id: string;
    trainer_id: string | null;
    dob: string;
    gender: string;
    emergency_contact: EmergencyContact;
    fitness_experience: FitnessExperience;
    referral_code: string;
    loyalty_points: number;
    loyalty_tier: LoyaltyTier;
    user?: User;
    trainer?: Trainer;
    subscription?: Subscription;
}

export interface EmergencyContact {
    name: string;
    phone: string;
    relationship: string;
}

export interface Trainer {
    id: string;
    user_id: string;
    gym_id: string;
    branch_ids: string[];
    bio: BilingualText;
    certifications: Certification[];
    specializations: string[];
    max_trainees: number;
    rating_avg: number;
    user?: User;
}

export interface Certification {
    name: string;
    issuer: string;
    expiry_date: string;
}

export interface Staff {
    id: string;
    user_id: string;
    gym_id: string;
    branch_id: string;
    employment_type: EmploymentType;
    hire_date: string;
    status: 'active' | 'on-leave' | 'terminated';
    user?: User;
}

export interface Package {
    id: string;
    gym_id: string;
    name: BilingualText;
    description: BilingualText;
    duration_days: number;
    price: number;
    includes_trainer: boolean;
    class_credits_per_month: number | null;
    max_freeze_days: number;
    tier_badge: PackageTier;
    feature_list: string[];
    is_active: boolean;
}

export interface Subscription {
    id: string;
    member_id: string;
    package_id: string;
    start_date: string;
    end_date: string;
    status: SubscriptionStatus;
    auto_renew: boolean;
    class_credits_remaining: number | null;
    package?: Package;
}

// --- Inertia Page Props ---

export interface PageProps {
    auth: {
        user: User;
    };
    gym: Gym;
    branch: Branch | null;
    branches: Branch[];
    locale: 'en' | 'ar';
    flash: {
        success?: string;
        error?: string;
        warning?: string;
    };
    ziggy: {
        url: string;
        port: number | null;
        defaults: Record<string, unknown>;
        routes: Record<string, unknown>;
    };
}

// --- Pagination ---

export interface PaginatedResponse<T> {
    data: T[];
    links: {
        first: string;
        last: string;
        prev: string | null;
        next: string | null;
    };
    meta: {
        current_page: number;
        from: number;
        last_page: number;
        per_page: number;
        to: number;
        total: number;
    };
}
