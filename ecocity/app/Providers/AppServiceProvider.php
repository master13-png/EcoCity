<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        require_once app_path('support.php');
        Gate::define('admin', fn ($u) => (bool) $u->admin);
        Gate::define('member', fn ($u) => ! $u->admin);
        Gate::define('captain', fn ($u, $team) => $team->captain_id === $u->id);
        Gate::define('account', fn ($u) => ! $u->blocked);
        Gate::define('guest', fn (?User $u) => ! $u);
    }
}
