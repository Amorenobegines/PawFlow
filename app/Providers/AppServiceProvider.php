<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

/** Proveedor de servicios para la aplicación */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra los servicios de la aplicación
     * 
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     * @return void este método se ejecuta después de que todos los servicios han sido registrados
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
