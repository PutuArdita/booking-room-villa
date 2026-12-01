<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\RoomType;
use Illuminate\Support\Facades\View;
use App\Models\Payment;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.public', function ($view) {
            $view->with('navRoomTypes', RoomType::bookable()->orderBy('base_price')->get(['id', 'name', 'slug']));
        });
        View::composer('layouts.admin', function ($view) {
            $view->with('pendingVerification', Payment::where('status', Payment::PENDING)->count());
        });
    }
}
