<?php

namespace EhsanMoradi\LaravelSms;

use Illuminate\Support\Facades\Http;

class FarazsmsSms
{
    protected $http;

    public function __construct()
    {
        $this->http = Http::baseUrl('https://api.farazsms.com')
            ->asJson()
            ->acceptJson()
            ->withHeaders([
                'Api-Key' => config('laravel-sms.farazsms.api_key'),
            ]);
    }

    public function simple($text, $recipients, $lineNumber = null, $numberFormat = 'english', $schedule = null)
    {
        if (!is_array($recipients)) $recipients = [$recipients];

        $params = [
            'text'          => $text,
            'recipients'    => $recipients,
            'line_number'   => $lineNumber ?? config('laravel-sms.farazsms.line_number'),
            'number_format' => $numberFormat,
        ];

        if ($schedule !== null) $params['schedule'] = $schedule;

        return $this->http->post('/ws/v1/sms/simple', $params);
    }

    public function pattern($code, $recipient, array $attributes = [], $lineNumber = null, $numberFormat = 'english')
    {
        $params = [
            'code'          => $code,
            'attributes'    => $attributes,
            'recipient'     => $recipient,
            'line_number'   => $lineNumber ?? config('laravel-sms.farazsms.line_number'),
            'number_format' => $numberFormat,
        ];

        return $this->http->post('/ws/v1/sms/pattern', $params);
    }

    public function balance()
    {
        return $this->http->get('/ws/v1/account/balance');
    }
}
