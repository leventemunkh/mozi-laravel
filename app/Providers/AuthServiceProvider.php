<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Simple role gate: requires 'role' column on users table.
        Gate::define('admin', function (?User $user) {
            return $user && $user->role === 'admin';
        });
    }
}
