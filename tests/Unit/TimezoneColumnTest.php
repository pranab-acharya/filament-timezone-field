<?php

use Filament\Tables\Columns\TextColumn;
use Tapp\FilamentTimezoneField\Tables\Columns\TimezoneColumn;

it('extends the Filament text column', function () {
    expect(TimezoneColumn::make('timezone'))->toBeInstanceOf(TextColumn::class);
});

it('formats the timezone name', function () {
    $column = TimezoneColumn::make('timezone')->formattedTimezone();

    expect($column->formatState('America/New_York'))->toBe('America, New York');
});

it('formats the offset and timezone name', function () {
    $column = TimezoneColumn::make('timezone')->formattedOffsetAndTimezone();

    expect($column->formatState('UTC'))->toBe('(UTC) UTC');
});

it('renders an empty string for an empty state', function () {
    $column = TimezoneColumn::make('timezone')->formattedTimezone();

    expect($column->formatState($column))->toBe('');
});
