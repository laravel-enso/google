<?php

namespace LaravelEnso\Google\Upgrades;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use LaravelEnso\Upgrade\Contracts\MigratesTable;
use LaravelEnso\Upgrade\Contracts\Prioritization;

class AddPlacesToGoogleSettings implements MigratesTable, Prioritization
{
    private const Columns = ['place_id' => 255, 'places_key' => 300, 'places_url' => 255];

    public function priority(): int
    {
        return Prioritization::Default - 1;
    }

    public function isMigrated(): bool
    {
        return Schema::hasColumns('google_settings', array_keys(self::Columns));
    }

    public function migrateTable(): void
    {
        $columns = Schema::getColumnListing('google_settings');
        $missing = array_diff_key(self::Columns, array_flip($columns));

        Schema::table('google_settings', function (Blueprint $table) use ($missing) {
            foreach ($missing as $column => $length) {
                $table->string($column, $length)->nullable();
            }
        });
    }
}
