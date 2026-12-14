<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('access-admin', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('manage-contact', function (User $user, Contact $contact): bool {
            return $user->isAdmin() || $user->id === $contact->user_id;
        });
    }
}
