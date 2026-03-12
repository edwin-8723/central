<?php

use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {

    Route::domain($domain)->group(function () {

        Route::get('/', function () {
            return 'Esto es central proyecto principal';
        });

        Route::get('/tenants', [\App\Http\Controllers\Central\TenantController::class, 'store']);

        Route::middleware([
            'auth:sanctum',
            config('jetstream.auth_session'),
            'verified',
        ])->group(function () {

            Route::get('/dashboard', function () {
                return view('dashboard');
            })->name('dashboard');

        });

    });

}