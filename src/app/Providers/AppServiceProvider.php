<?php

namespace App\Providers;

use App\UseCases\Repositories\ToDoRepositoryInterface;
use App\Infrastructure\EloquentToDoRepository;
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
            EloquentToDoRepository::class,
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
