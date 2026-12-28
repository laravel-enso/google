# Google

[![License](https://poser.pugx.org/laravel-enso/google/license)](LICENSE)
[![Stable](https://poser.pugx.org/laravel-enso/google/version)](https://packagist.org/packages/laravel-enso/google)
[![Downloads](https://poser.pugx.org/laravel-enso/google/downloads)](https://packagist.org/packages/laravel-enso/google)
[![PHP](https://img.shields.io/badge/php-8.0%2B-777bb4.svg)](composer.json)
[![Issues](https://img.shields.io/github/issues/laravel-enso/google.svg)](https://github.com/laravel-enso/google/issues)
[![Merge Requests](https://img.shields.io/github/issues-pr/laravel-enso/google.svg)](https://github.com/laravel-enso/google/pulls)

## Description

Google adds Google-related settings, geocoding helpers, Places review access, and a reCAPTCHA validation rule for Laravel Enso.

The package stores Google settings in a single database record. Manage the keys, IDs, and service URLs under Integrations.

## Installation

Install the package:

```bash
composer require laravel-enso/google
```

Run the package migrations:

```bash
php artisan migrate
```

Optional publish:

```bash
php artisan vendor:publish --tag=google-config
```

## Upgrading existing installations

Run `php artisan enso:upgrade` after updating the package. The upgrade adds missing Google Places columns before the Maps ID step and preserves existing values. Check the Places URL, key and place ID in Integrations if the installation predates Places support.

## Features

- Settings record for Google integration keys and IDs.
- Settings endpoints under `integrations.google.settings`.
- Geocoding and Places helper services.
- Invokable reCAPTCHA validation rule with optional action matching.
- Manual upgrade helper for restoring settings columns and importing configured values.

## Usage

Resolve current runtime settings through the settings model:

```php
use LaravelEnso\Google\Models\Settings;

$mapsKey = Settings::mapsKey();
$mapId = Settings::mapId();
$placesKey = Settings::placesKey();
$recaptchaKey = Settings::recaptchaKey();
```

### reCAPTCHA

Set `recaptcha_url` and `recaptcha_secret` in Google settings. Use `required` alongside the rule so Laravel also rejects missing tokens.

```php
use LaravelEnso\Google\Validation\Recaptcha;

return [
    'g-recaptcha-response' => ['required', new Recaptcha()],
];
```

If the client requests a token for the `submit` action, use `new Recaptcha('submit')` to require an exact match. The default `new Recaptcha()` skips the action check.

The rule sends the secret and token in the body of a form POST. It uses an eight-second timeout and does not follow redirects. Validation fails if the settings are incomplete, the connection fails, or the endpoint fails to return a 2xx response with a boolean `success` of `true`.

## API

### HTTP routes

- `GET api/integrations/google/settings`
- `PATCH api/integrations/google/settings/{settings}`

### Services

- `LaravelEnso\\Google\\APIs\\Geocoding`
- `LaravelEnso\\Google\\APIs\\Reviews`
- `LaravelEnso\\Google\\Validation\\Recaptcha`

## Depends On

Required Enso packages:

- [`laravel-enso/forms`](https://docs.laravel-enso.com/backend/forms.html) [↗](https://github.com/laravel-enso/forms)
- [`laravel-enso/helpers`](https://docs.laravel-enso.com/backend/helpers.html) [↗](https://github.com/laravel-enso/helpers)
- [`laravel-enso/migrator`](https://docs.laravel-enso.com/backend/migrator.html) [↗](https://github.com/laravel-enso/migrator)
- [`laravel-enso/upgrade`](https://docs.laravel-enso.com/backend/upgrade.html) [↗](https://github.com/laravel-enso/upgrade)

Companion frontend package:

- [`@enso-ui/google`](https://docs.laravel-enso.com/frontend/google.html) [↗](https://github.com/enso-ui/google)

## Contributions

are welcome. Pull requests are great, but issues are good too.

Thank you to all the people who already contributed to Enso!
