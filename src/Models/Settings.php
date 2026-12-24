<?php

namespace LaravelEnso\Google\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;
use LaravelEnso\Google\Database\Factories\SettingsFactory;
use LaravelEnso\Helpers\Casts\Encrypt;

class Settings extends Model
{
    use HasFactory;

    protected $table = 'google_settings';

    protected $guarded = ['id'];

    public static function current(): self
    {
        $id = Config::get('enso.google.settingsId');

        return self::find($id)
            ?? self::factory()->create(['id' => $id]);
    }

    public static function recaptchaSecret(): ?string
    {
        return self::current()->recaptcha_secret;
    }

    public static function recaptchaUrl(): ?string
    {
        return self::current()->recaptcha_url;
    }

    public static function recaptchaKey(): ?string
    {
        return self::current()->recaptcha_key;
    }

    public static function placeId(): ?string
    {
        return self::current()->place_id;
    }

    public static function adsId(): ?string
    {
        return self::current()->ads_id;
    }

    public static function tagManagerId(): ?string
    {
        return self::current()->tag_manager_id;
    }

    public static function mapId(): ?string
    {
        return self::current()->map_id;
    }

    public static function mapsKey(): ?string
    {
        return self::current()->maps_key;
    }

    public static function geocodingKey(): ?string
    {
        return self::current()->geocoding_key;
    }

    public static function placesKey(): ?string
    {
        return self::current()->places_key;
    }

    public static function mapsURL(): ?string
    {
        return self::current()->maps_url;
    }

    public static function placesURL(): ?string
    {
        return self::current()->places_url;
    }

    public function recaptchaIncomplete(): bool
    {
        return ! $this->recaptcha_url || ! $this->recaptcha_secret;
    }

    protected static function newFactory()
    {
        return SettingsFactory::new();
    }

    protected function casts(): array
    {
        return [
            'analytics_id' => Encrypt::class,
            'ads_id' => Encrypt::class,
            'tag_manager_id' => Encrypt::class,
            'place_id' => Encrypt::class,
            'map_id' => Encrypt::class,
            'maps_key' => Encrypt::class,
            'geocoding_key' => Encrypt::class,
            'places_key' => Encrypt::class,
            'recaptcha_key' => Encrypt::class,
            'recaptcha_secret' => Encrypt::class,
        ];
    }
}
