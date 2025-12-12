## Laravel Weather Machine

This provides a Laravel style wrapper for the Weather Machine api. For more information regarding request and response formats, visit: https://weathermachine.io/docs

As Weather Machine outputs Darksky format this package is based on Laravel Darksky by Jack Naughton(naughtonium): https://github.com/naughtonium/laravel-dark-sky

### Install

Require this package with composer using the following command:

``` bash
$ composer require brookedot/laravel-weather-machine
```


After updating composer, add the service provider to the `providers` array in `config/app.php`

```php
BrookeDot\LaravelWeatherMachine\LaravelWeatherMachineServiceProvider::class,
```

To register a facade accessor, add the following to `config/app.php` `aliases` array
```php
'WeatherMachine' => \BrookeDot\LaravelWeatherMachine\Facades\WeatherMachine::class,
```

### Configuration

Add the following line to the .env file:

```sh
WEATHER_MACHINE_API_KEY=<your_weather_machine_api_key>
```


### Usage
For full details of response formats, visit: https://weathermachine.io/docs#json-api

#### Required
##### location(lat, lon)
Pass in latitude and longitude coordinates for a basic response
``` php
WeatherMachine::location(lat, lon)->get();
```

##### source(source)
Pass in weather source, will default to mock but throw a warning
``` php
WeatherMachine::location(lat, lon)->source('open_weather')->get();
```
#### Optional Parameters
For full details of optional parameters, visit: https://weathermachine.io/docs#json-api

##### units(us|si|ca|uk|m)
Specify units for unit based responses defaults to us

``` php
WeatherMachine::location(lat, lon)->units('uk')->get();
```

##### output(base|full)
Specify output type defaults to base
``` php
WeatherMachine::location(lat, lon)->output('full')->get();
```

#### Helpers
The following are shorthand helpers to add readability. Note: only one may be used per query.
```php
->currently()
->minutely()
->hourly()
->daily()
->alerts()
```

For example:
```php
WeatherMachine::location($lat, $lon)->source('open_weather')->hourly()
WeatherMachine::location($lat, $lon)->source('open_weather')->alerts()
```

### Credits

- [Brooke.][link-author]
- [Jack Naughton][link-darksky-author]
- [All Contributors][link-contributors]

### License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

[link-author]: https://github.com/brookedot
[link-darksky-author]: https://github.com/holiehandgrenade
[link-contributors]: ../../contributors
