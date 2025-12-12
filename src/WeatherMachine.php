<?php

namespace BrookeDot\LaravelWeatherMachine;

use GuzzleHttp\Client;

class WeatherMachine
{
    protected $apiKey;

    protected $endpoint = 'https://weathermachine.io/forecast/';

    protected $lat;

    protected $lon;

    protected $source;

    protected $params = [];

    protected $excludeables = [
        'currently',
        'minutely',
        'hourly',
        'daily',
        'alerts',
        'flags',
    ];

    protected $availableSources = [
        'accuweather',
        'aeris_weather',
        'apple_weather',
        'custom_weather',
        'foreca',
        'mock',
        'open_weather',
        'pirate_weather',
        'the_weather_company',
        'tomorrow_io',
        'visual_crossing',
        'weatherbit',
    ];

    protected $availableUnits = [
        'us',
        'si',
        'uk',
        'ca',
        'm',
    ];

    protected $availableOutputs = [
        'base',
        'full',
    ];

    /**
     * Weather Machine constructor.
     */
    public function __construct()
    {
        $this->apiKey = config('weather-machine.apikey');
        $this->endpoint = $this->endpoint.$this->apiKey;
        $this->source = 'mock';
        $this->params['units'] = 'us';
        $this->params['output'] = 'base';
    }

    /**
     * Sets the latitude and longitude. Must be set
     *
     * @return $this
     */
    public function location($lat, $lon)
    {
        $this->lat = $lat;
        $this->lon = $lon;

        return $this;
    }

    /**
     * Sets the weather data source. Must be set
     *
     * @return $this
     */
    public function source($source)
    {
        if (! in_array($source, $this->availableSources)) {
            trigger_error('Invalid source specified, defaulting to mock. Use source() to set it. See: https://weathermachine.io/docs#adding-sources', E_USER_WARNING);
            $this->source = 'mock';

            return $this;
        }
        $this->source = $source;

        return $this;
    }

    /**
     * Builds the endpoint url and sends the get request
     *
     * @return mixed
     */
    public function get()
    {
        if (! $this->lat || ! $this->lon) {
            throw new \InvalidArgumentException('Latitude and longitude are required. Use location() to set them.');
        }

        if (! $this->source) {
            trigger_error('Weather source not specified, defaulting to mock. Use source() to set it. See: https://weathermachine.io/docs#adding-sources', E_USER_WARNING);
            $this->source = 'mock';
        }

        $this->params['source'] = $this->source;

        $url = $this->endpoint.'/'.$this->lat.','.$this->lon;

        $client = new Client;

        return json_decode($client->get($url, [
            'query' => $this->params,
        ])->getBody());
    }

    /**
     * Sets the return units
     *
     * @return $this
     */
    public function units($unit)
    {

        if (! in_array($unit, $this->availableUnits)) {
            trigger_error('Invalid unit specified, setting to us.', E_USER_WARNING);

            $this->params['units'] = 'us';

            return $this;
        }
        $this->params['units'] = $unit;

        return $this;
    }

    /**
     * Sets the return output format
     *
     * @return $this
     */
    public function output($output)
    {

        if (! in_array($output, $this->availableOutputs)) {
            trigger_error('Invalid output specified, setting to base.', E_USER_WARNING);
            $this->params['output'] = 'base';

            return $this;
        }
        $this->params['output'] = $output;

        return $this;
    }

    // /////////////////////////////////////////////////////////////////
    // ////////////////////////// HELPERS //////////////////////////////
    // /////////////////////////////////////////////////////////////////

    /**
     * Filters out metadata to get only currently
     *
     * @return $this
     */
    public function currently()
    {
        return $this->get()->currently;
    }

    /**
     * Filters out metadata to get only minutely
     *
     * @return $this
     */
    public function minutely()
    {
        return $this->get()->minutely->data;
    }

    /**
     * Filters out metadata to get only hourly
     *
     * @return $this
     */
    public function hourly()
    {
        return $this->get()->hourly->data;
    }

    /**
     * Filters out metadata to get only daily
     *
     * @return $this
     */
    public function daily()
    {
        return $this->get()->daily->data;
    }

    /**
     * Filters out metadata to get only alerts
     *
     * @return $this
     */
    public function alerts()
    {
        return $this->get()->alerts->data;
    }
}
