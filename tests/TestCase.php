<?php

namespace EhsanMoradi\LaravelSms\Tests;

use EhsanMoradi\LaravelSms\Provider\SmsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            SmsServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'Farazsms' => \EhsanMoradi\LaravelSms\Facade\Farazsms::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('laravel-sms.farazsms.api_key', 'test-api-key');
        $app['config']->set('laravel-sms.farazsms.line_number', '90008361');
    }
}
