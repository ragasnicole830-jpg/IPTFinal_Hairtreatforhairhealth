<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\User;
use App\Observers\AppointmentObserver;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Appointment::observe(AppointmentObserver::class);
        Paginator::useBootstrapFive();

        Blade::if('role', function (string $roles): bool {
            /** @var User|null $user */
            $user = auth()->user();

            if (! $user) {
                return false;
            }

            $roleList = collect(explode('|', $roles))
                ->map(fn (string $role) => trim($role))
                ->filter()
                ->values()
                ->all();

            return $user->hasAnyRole($roleList);
        });
    }
}
