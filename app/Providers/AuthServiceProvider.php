<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\Tour::class => \App\Policies\TourPolicy::class,
        \App\Models\Booking::class => \App\Policies\BookingPolicy::class,
        \App\Models\Blog::class => \App\Policies\BlogPolicy::class,
        \App\Models\User::class => \App\Policies\UserPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('admin', function ($user) {
            return $user->hasRole('super-admin') || $user->hasRole('admin') || $user->hasRole('editor');
        });

        Gate::define('super-admin', function ($user) {
            return $user->hasRole('super-admin');
        });

        Gate::before(function ($user) {
            if ($user->hasRole('super-admin')) {
                return true;
            }
        });
    }
}
