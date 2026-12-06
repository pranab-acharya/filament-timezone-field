<?php

use Filament\Forms\Components\Select;
use Tapp\FilamentTimezoneField\Enums\Region;
use Tapp\FilamentTimezoneField\Forms\Components\TimezoneSelect;

it('extends the Filament select field', function () {
    expect(TimezoneSelect::make('timezone'))->toBeInstanceOf(Select::class);
});

it('lists all timezones with offset and name by default', function () {
    $options = TimezoneSelect::make('timezone')->getOptions();

    expect($options)
        ->toHaveKey('America/New_York')
        ->toHaveKey('UTC');

    expect($options['America/New_York'])
        ->toStartWith('(UTC')
        ->toContain('New York');
});

it('lists only the timezones of the given country', function () {
    $options = TimezoneSelect::make('timezone')->byCountry('US')->getOptions();

    expect($options)
        ->toHaveKey('America/New_York')
        ->not->toHaveKey('Europe/London');
});

it('lists the timezones of several countries', function () {
    $options = TimezoneSelect::make('timezone')->byCountry(['US', 'GB'])->getOptions();

    expect($options)
        ->toHaveKey('America/New_York')
        ->toHaveKey('Europe/London');
});

it('lists only the timezones of the given region enum', function () {
    $options = TimezoneSelect::make('timezone')->byRegion(Region::Europe)->getOptions();

    expect($options)
        ->toHaveKey('Europe/London')
        ->not->toHaveKey('America/New_York');
});

it('lists the timezones of an array of regions given as integers', function () {
    $options = TimezoneSelect::make('timezone')
        ->byRegion([DateTimeZone::AUSTRALIA, DateTimeZone::EUROPE])
        ->getOptions();

    expect($options)
        ->toHaveKey('Australia/Sydney')
        ->toHaveKey('Europe/London')
        ->not->toHaveKey('America/New_York');
});

it('can hide the offset', function () {
    $options = TimezoneSelect::make('timezone')->hideOffset()->getOptions();

    expect($options['America/New_York'])
        ->not->toStartWith('(')
        ->toContain('New York');
});

it('can hide the names', function () {
    $options = TimezoneSelect::make('timezone')->hideNames()->getOptions();

    expect($options['America/New_York'])
        ->toStartWith('UTC')
        ->not->toContain('New York');
});

it('supports the GMT timezone type', function () {
    $field = TimezoneSelect::make('timezone')->timezoneType('gmt');

    expect($field->getTimezoneType())->toBe('GMT');
    expect($field->getOptions()['America/New_York'])->toStartWith('(GMT');
});

it('supports a closure for the country', function () {
    $options = TimezoneSelect::make('timezone')->byCountry(fn () => 'US')->getOptions();

    expect($options)->toHaveKey('America/New_York')->not->toHaveKey('Europe/London');
});

it('exposes its options to the select through the options closure', function () {
    expect(TimezoneSelect::make('timezone')->getOptions())->toBeArray()->not->toBeEmpty();
});
