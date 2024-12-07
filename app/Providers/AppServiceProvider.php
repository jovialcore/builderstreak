<?php

namespace App\Providers;

use App\Models\Streak;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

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

        if (config('app.env') !== 'local') {

            URL::forceScheme('https');
        }

        Schema::defaultStringLength(191);

        Gate::define('viewPulse', function (User $user) {

            return in_array($user->email, ['chidideveloper@gmail.com', 'jollydosky@gmail.com']) ?? false;
        });


        Gate::define('createStreak', function (User $user) {

            // you need to pass the streak and not make a new call here tho but anyway
            $v = Streak::hasNoActiveStreak() ?? false;

        });
    }
}
