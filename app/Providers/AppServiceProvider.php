<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\RoomType;
use Illuminate\Support\Facades\View;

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
    }
}
