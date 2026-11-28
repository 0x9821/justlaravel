<?php

namespace App\Providers;

use App\Http\Middleware\ForgeAdmin;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class ForgeUiServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Livewire::setUpdateRoute(function ($handle, $path) {
            return Route::post('/forge-admin'.$path, $handle)
                ->middleware(['web', 'throttle:120,1', ForgeAdmin::class])
                ->name('forge.');
        });
    }
}
