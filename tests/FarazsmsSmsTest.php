<?php

namespace EhsanMoradi\LaravelSms\Tests;

use EhsanMoradi\LaravelSms\Facade\Farazsms;
use EhsanMoradi\LaravelSms\FarazsmsSms;
use Illuminate\Support\Facades\Http;

class FarazsmsSmsTest extends TestCase
{
    public function test_simple_posts_json_to_farazsms_simple_endpoint()
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        $sms = new FarazsmsSms();
        $response = $sms->simple('test message', '09120000000');

        $this->assertTrue($response->successful());

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/sms/simple'
                && $request->method() === 'POST'
                && $request->hasHeader('Api-Key', 'test-api-key')
                && $request->hasHeader('Content-Type', 'application/json')
                && $request->hasHeader('Accept', 'application/json')
                && $request['text'] === 'test message'
                && $request['recipients'] === ['09120000000']
                && $request['line_number'] === '90008361'
                && $request['number_format'] === 'english';
        });
    }

    public function test_simple_accepts_recipient_arrays_and_explicit_line_number()
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        $sms = new FarazsmsSms();
        $sms->simple('hello', ['09120000000', '09120000002'], '50002178584000', 'persian');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/sms/simple'
                && $request['recipients'] === ['09120000000', '09120000002']
                && $request['line_number'] === '50002178584000'
                && $request['number_format'] === 'persian';
        });
    }

    public function test_pattern_posts_json_to_farazsms_pattern_endpoint()
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        $sms = new FarazsmsSms();
        $response = $sms->pattern('pattern-code', '09120000000', ['var1' => '1']);

        $this->assertTrue($response->successful());

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/sms/pattern'
                && $request->method() === 'POST'
                && $request->hasHeader('Api-Key', 'test-api-key')
                && $request->hasHeader('Content-Type', 'application/json')
                && $request->hasHeader('Accept', 'application/json')
                && $request['code'] === 'pattern-code'
                && $request['attributes'] === ['var1' => '1']
                && $request['recipient'] === '09120000000'
                && $request['line_number'] === '90008361'
                && $request['number_format'] === 'english';
        });
    }

    public function test_balance_gets_account_balance_with_api_key()
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        $sms = new FarazsmsSms();
        $response = $sms->balance();

        $this->assertTrue($response->successful());

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/account/balance'
                && $request->method() === 'GET'
                && $request->hasHeader('Api-Key', 'test-api-key')
                && $request->hasHeader('Accept', 'application/json');
        });
    }

    public function test_facade_simple_uses_farazsms_driver()
    {
        Http::fake([
            'https://api.farazsms.com/*' => Http::response(['status' => 'success'], 200),
        ]);

        $response = Farazsms::simple('facade message', '09120000000');

        $this->assertTrue($response->successful());

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.farazsms.com/ws/v1/sms/simple'
                && $request->hasHeader('Api-Key', 'test-api-key')
                && $request['text'] === 'facade message';
        });
    }
}
