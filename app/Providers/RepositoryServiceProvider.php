<?php

namespace App\Providers;

use App\Repositories\Eloquent\PlanRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Interfaces\PlanRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $repositories = [
            PlanRepositoryInterface::class   => PlanRepository::class,
            UserRepositoryInterface::class   => UserRepository::class,
        ];

        foreach ($repositories as $interface => $repository) {
            $this->app->bind($interface, $repository);
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}