<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (v1)
|--------------------------------------------------------------------------
| Stateless token-based authentication for mobile PWA and scanner devices.
*/

Route::prefix('v1')->group(function () {
    // Public health check
    Route::get('/health', fn () => response()->json(['status' => 'ok']));

    // Scanner endpoints (device token auth)
    Route::prefix('scanner')->middleware(['auth:sanctum', 'ability:scanner'])->group(function () {
        // POST /api/v1/scanner/validate — QR check-in validation
    });

    // Member endpoints (member token auth)
    Route::middleware(['auth:sanctum'])->group(function () {
        // GET /api/v1/member/profile
        // GET /api/v1/member/qr-token
        // etc. — will be implemented per module
    });
});
