<?php

namespace BrookeDot\LaravelWeatherMachine;

use Illuminate\Support\ServiceProvider;

class LaravelWeatherMachineServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function boot()
    {
        $source = dirname(__DIR__).'/config/weather-machine.php';

        $this->publishes([$source => config_path('weather-machine.php')]);

        $this->mergeConfigFrom($source, 'weather-machine');
    }

    /**
     * Register any package services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('weather-machine', function ($app) {
            return new WeatherMachine;
        });
    }
}
