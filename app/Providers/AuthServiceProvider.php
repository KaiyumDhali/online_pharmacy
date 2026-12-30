<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        // demo installation: customers may try every feature except administration
        Gate::before(function ($user, string $ability) {
            if (config('pharmacy.demo_mode') && $user->hasRole('customer')
                && !preg_match('/user management|company setting|dbbackup|database/i', $ability)) {
                return true;
            }
        });
    }
}
