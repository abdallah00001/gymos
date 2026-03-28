<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),

            'auth' => fn () => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'gym_id' => $request->user()->gym_id ?? null,
                    'type' => $request->user()->type ?? 'staff',
                    'name' => $request->user()->name ?? ['en' => 'User', 'ar' => 'مستخدم'],
                    'email' => $request->user()->email,
                    'avatar_path' => $request->user()->avatar_path ?? null,
                    'locale' => $request->user()->locale ?? 'en',
                    'is_active' => $request->user()->is_active ?? true,
                    'roles' => $request->user()->getRoleNames()->toArray(),
                    'permissions' => $request->user()->getAllPermissions()->pluck('name')->toArray(),
                    'current_branch_id' => session('current_branch_id'),
                ] : null,
            ],

            'gym' => fn () => null, // Will be resolved by TenantContext middleware later

            'branch' => fn () => null, // Will be resolved by TenantContext middleware later

            'branches' => fn () => [], // Will be resolved by TenantContext middleware later

            'locale' => fn () => $request->user()?->locale ?? session('locale', 'en'),

            'flash' => fn () => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'warning' => $request->session()->get('warning'),
            ],
        ];
    }
}
