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
        Task::class => TaskPolicy::class,
        Event::class => EventPolicy::class,
    ];


    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Admin only access
        Gate::define('admin-only', function ($user) {
            return $user->isAdmin();
        });

        // Task & Event overview (Admin + Employee)
        Gate::define('access-task-module', function ($user) {
            return in_array($user->role, ['admin', 'employee']);
        });

        // Employee only
        Gate::define('employee-only', function ($user) {
            return $user->isEmployee();
        });
    }
}
