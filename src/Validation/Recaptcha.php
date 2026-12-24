<?php

namespace LaravelEnso\Google\Validation;

use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use LaravelEnso\Google\Models\Settings;

class Recaptcha implements InvokableRule
{
    public function __construct(private ?string $action = null) {}

    public function __invoke($attribute, $value, $fail)
    {
        $settings = Settings::current();

        $fails = $settings->recaptchaIncomplete()
            || ! is_string($value) || $value === ''
            || ! $this->verified($settings, $value);

        if ($fails) {
            $fail(__('Recaptcha verification failed, please reload the page...'));
        }
    }

    private function verified(Settings $settings, string $token): bool
    {
        try {
            $response = Http::asForm()->timeout(8)->withoutRedirecting()
                ->post($settings->recaptcha_url, [
                    'secret' => $settings->recaptcha_secret,
                    'response' => $token,
                ]);
        } catch (ConnectionException) {
            return false;
        }

        return $response->successful() && $response->json('success') === true
            && ($this->action === null || $response->json('action') === $this->action);
    }
}
