<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\TextInput;
use Filament\Support\RawJs;

class RupiahInput extends TextInput
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->prefix('Rp')
            ->mask(RawJs::make('$money($input, \',\', \'.\', 0)'))
            ->inputMode('numeric')
            ->step(1)
            ->rule('numeric')
            ->formatStateUsing(fn (mixed $state): ?float => self::normalize($state))
            ->dehydrateStateUsing(fn (mixed $state): ?float => self::normalize($state))
            ->mutateStateForValidationUsing(fn (mixed $state): ?float => self::normalize($state));
    }

    public static function normalize(mixed $state): ?float
    {
        if (blank($state)) {
            return null;
        }

        if (is_int($state) || is_float($state)) {
            return (float) $state;
        }

        $value = trim((string) $state);

        if (preg_match('/^-?\d+\.\d{2}$/', $value) === 1) {
            return (float) $value;
        }

        return (float) str_replace('.', '', $value);
    }
}
