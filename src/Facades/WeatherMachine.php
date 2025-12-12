<?php

namespace BrookeDot\LaravelWeatherMachine\Facades;

use Illuminate\Support\Facades\Facade;

class WeatherMachine extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'weather-machine';
    }
}
