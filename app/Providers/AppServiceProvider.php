<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\DAO\UserDAOInterface;
use App\DAO\UserDAO;
use App\BO\UserBOInterface;
use App\BO\UserBO;
use App\Services\UserServiceInterface;
use App\Services\UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserDAOInterface::class, UserDAO::class);
        $this->app->bind(UserBOInterface::class, UserBO::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
