<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use LaravelEnso\Google\Models\Settings;
use LaravelEnso\Google\Validation\Recaptcha;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RecaptchaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Settings::query()->updateOrCreate([
            'id' => Config::get('enso.google.settingsId'),
        ], [
            'recaptcha_url' => 'https://recaptcha.test/verify',
            'recaptcha_secret' => 'test-secret',
        ]);
    }

    #[Test]
    public function passes_when_google_confirms_the_token(): void
    {
        Http::fake([
            'https://recaptcha.test/verify*' => Http::response(['success' => true]),
        ]);

        $validator = Validator::make([
            'captcha' => 'valid-token',
        ], [
            'captcha' => [new Recaptcha()],
        ]);

        $this->assertTrue($validator->passes());

        Http::assertSent(fn($request) => $request->url() === 'https://recaptcha.test/verify'
            && $request->method() === 'POST'
            && $request->hasHeader('Content-Type', 'application/x-www-form-urlencoded')
            && $request['secret'] === 'test-secret' && $request['response'] === 'valid-token');
    }

    #[Test]
    public function fails_when_google_rejects_the_token(): void
    {
        Http::fake([
            'https://recaptcha.test/verify*' => Http::response(['success' => false]),
        ]);

        $validator = Validator::make([
            'captcha' => 'invalid-token',
        ], [
            'captcha' => [new Recaptcha()],
        ]);

        $this->assertTrue($validator->fails());
        $this->assertSame(
            'Recaptcha verification failed, please reload the page...',
            $validator->errors()->first('captcha')
        );
    }

    #[Test]
    public function verifies_the_requested_action_and_rejects_malformed_or_failed_responses(): void
    {
        Http::preventStrayRequests();
        Http::fakeSequence()->push(['success' => true, 'action' => 'submit'])
            ->push(['success' => true, 'action' => 'different'])
            ->push(['success' => true])
            ->push(['success' => 'false', 'action' => 'submit'])
            ->push(['success' => true, 'action' => 'submit'], 503)
            ->push('<html>error</html>');

        foreach ([true, false, false, false, false, false] as $expected) {
            $validator = Validator::make(['captcha' => 'token'], ['captcha' => [new Recaptcha('submit')]]);
            $this->assertSame($expected, $validator->passes());
        }
    }

    #[Test]
    public function connection_failure_is_a_validation_error(): void
    {
        Http::fake(['*' => Http::failedConnection()]);
        $validator = Validator::make(['captcha' => 'token'], ['captcha' => [new Recaptcha()]]);
        $this->assertTrue($validator->fails());
    }
}
