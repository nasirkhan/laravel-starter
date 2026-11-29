<?php

namespace App\Providers;

use App\Models\User;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Blaze\Blaze;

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
        /**
         * Prevent lazy loading, silently discarding attributes, and accessing missing attributes.
         */
        View::addNamespace('flash', resource_path('views/vendor/flash'));

        Model::shouldBeStrict(! app()->isProduction());

        /**
         * Change default string length.
         *
         * MariaDB 10.5 allows index keys to be 3072 chars.
         * MySQL 8.0 appears to be allowing only 1000 chars.
         */
        Schema::defaultStringLength(191);

        /**
         * Register Event Listeners.
         */
        $this->registerEventListeners();

        /**
         * Register Model Observers.
         * This is where you can register observers for your models.
         */
        // User model observer
        User::observe(UserObserver::class);

        /**
         * Implicitly grant "Super Admin" role all permissions
         * This works in the app by using gate-related functions like auth()->user->can() and @can().
         */
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super admin') ? true : null;
        });

        if (env('BLAZE_ENABLED', true) !== false) {
            Blaze::optimize()->in(resource_path('views/components'));
        }
    }

    public function registerEventListeners(): void
    {
        // Register event listeners here when needed
    }
}
