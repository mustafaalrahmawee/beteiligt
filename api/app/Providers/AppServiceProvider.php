<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        // Aufgaben, die nur für die Rolle Administration vorgesehen sind; an der Route: ->can('administrate').
        Gate::define('administrate', fn (User $user) => $user->role === Role::Administration);
    }
}
