<?php

namespace EhsanMoradi\LaravelSms\Facade;

use Illuminate\Support\Facades\Facade;
use EhsanMoradi\LaravelSms\FarazsmsSms;

/**
 * @method static simple(string $text, string|array $recipients, string $lineNumber = null, string $numberFormat = 'english', $schedule = null)
 * @method static pattern(string $code, string $recipient, array $attributes = [], string $lineNumber = null, string $numberFormat = 'english')
 * @method static balance()
 */
class Farazsms extends Facade
{
    protected static function getFacadeAccessor()
    {
        return new FarazsmsSms();
    }
}
