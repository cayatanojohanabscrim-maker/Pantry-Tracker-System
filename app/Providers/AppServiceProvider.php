<?php

namespace App\Providers;

use App\Models\Item;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();
        \Illuminate\Validation\Rules\Password::defaults(fn () => \Illuminate\Validation\Rules\Password::min(8)->mixedCase()->numbers());
        View::composer('layouts.harvest', function ($view) {
            $view->with('navLowStockCount', Item::lowStock()->count());
        });
        foreach ([Item::class, \App\Models\Category::class, \App\Models\Donor::class, \App\Models\Donation::class, \App\Models\User::class] as $model) {
            foreach (['created'=>'create','updated'=>'update','deleted'=>'delete'] as $event=>$action) {
                $model::$event(function ($record) use ($action) {
                    if (app()->runningInConsole() && ! app()->runningUnitTests()) { return; }
                    if ($action === 'update' && $record instanceof \App\Models\User && $record->wasChanged('last_login_at')) { return; }
                    app(\App\Services\ActivityLogger::class)->record($action, $record);
                });
            }
        }
    }
}
