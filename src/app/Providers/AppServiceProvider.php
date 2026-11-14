<?php

namespace App\Providers;

use App\Repositories\ToDoInterface as ToDoRepositoryInterface;
use App\Repositories\ToDo as ToDoRepository;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // app()でinterfaceはnewできないので、そのinterfaceが入ってきたときにdefaultでnewしてくれる(紐付ける)classが設定できる
        $this->app->bind(
            ToDoRepositoryInterface::class,
            ToDoRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
