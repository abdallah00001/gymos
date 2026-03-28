<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public / Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return Inertia::render('Auth/Login');
})->name('login')->middleware('guest');

Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::post('/locale', function (\Illuminate\Http\Request $request) {
    $locale = $request->validate(['locale' => 'required|in:en,ar'])['locale'];
    session(['locale' => $locale]);
    if ($request->user()) {
        $request->user()->update(['locale' => $locale]);
    }
    return back();
})->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard/Index', [
            'stats' => [
                'live_checkins' => 0,
                'active_members' => 0,
                'expiring_soon' => 0,
                'revenue_today' => 0,
                'new_enrollments' => 0,
                'staff_on_shift' => 0,
                'lead_pipeline' => 0,
                'classes_today' => 0,
                'currently_in_gym' => 0,
                'frozen_subs' => 0,
                'stock_alerts' => 0,
                'unsigned_waivers' => 0,
            ],
        ]);
    })->name('dashboard');

    // Branch switching
    Route::post('/branch/switch', function (\Illuminate\Http\Request $request) {
        session(['current_branch_id' => $request->input('branch_id')]);
        return back();
    })->name('branch.switch');

    // ── Designed module pages ──
    Route::get('/staff', fn () => Inertia::render('Staff/Index'))->name('staff.index');
    Route::get('/trainers', fn () => Inertia::render('Trainers/Index'))->name('trainers.index');
    Route::get('/members', fn () => Inertia::render('Members/Index'))->name('members.index');
    Route::get('/packages', fn () => Inertia::render('Packages/Index'))->name('packages.index');
    Route::get('/inventory', fn () => Inertia::render('Inventory/Index'))->name('inventory.index');

    // ── Placeholder stubs (remaining modules) ──
    $placeholders = [
        'checkin'   => ['name' => 'Check-In',   'icon' => '📱'],
        'classes'   => ['name' => 'Classes',     'icon' => '📅'],
        'crm'       => ['name' => 'CRM',         'icon' => '🎯'],
        'loyalty'   => ['name' => 'Loyalty',     'icon' => '🏆'],
        'waivers'   => ['name' => 'Waivers',     'icon' => '📝'],
        'goals'     => ['name' => 'Goals',       'icon' => '🎯'],
        'reports'   => ['name' => 'Reports',     'icon' => '📊'],
        'settings'  => ['name' => 'Settings',    'icon' => '⚙️'],
    ];

    foreach ($placeholders as $slug => $meta) {
        Route::get("/{$slug}", fn () => Inertia::render('Placeholder', [
            'module' => $meta['name'],
            'icon' => $meta['icon'],
        ]))->name($slug . '.index');
    }
});
