<?php

use Filament\Support\Contracts\HasLabel;
use Tapp\FilamentTimezoneField\Enums\Region;

it('is a labelled backed enum mapped to the DateTimeZone constants', function () {
    expect(Region::Europe)->toBeInstanceOf(HasLabel::class);
    expect(Region::Europe->value)->toBe(DateTimeZone::EUROPE);
    expect(Region::Europe->getLabel())->toBe('Europe');
});
