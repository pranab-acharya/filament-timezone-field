<?php

use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;
use Tapp\FilamentTimezoneField\Tables\Filters\TimezoneSelectFilter;

it('extends the Filament select filter', function () {
    expect(TimezoneSelectFilter::make('timezone'))->toBeInstanceOf(SelectFilter::class);
});

it('provides the timezone options', function () {
    $options = TimezoneSelectFilter::make('timezone')->byCountry('US')->getOptions();

    expect($options)->toHaveKey('America/New_York')->not->toHaveKey('Europe/London');
});

it('builds a select form field with the timezone options', function () {
    $field = TimezoneSelectFilter::make('timezone')->hideOffset()->getFormField();

    expect($field)->toBeInstanceOf(Select::class);
    expect($field->getOptions())->toHaveKey('America/New_York');
    expect($field->getOptions()['America/New_York'])->not->toStartWith('(');
});
