<?php

namespace Knox\Pesapal;

use Illuminate\Support\ServiceProvider;

class PesapalServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $configPath = __DIR__ . '/config/pesapal.php';

        $this->mergeConfigFrom($configPath, 'pesapal');
        $this->publishes([$configPath => config_path('pesapal.php')], 'config');
        $this->loadRoutesFrom(__DIR__ . '/routes.php');
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('pesapal',function () {
            return new Pesapal;
        });
    }
}
