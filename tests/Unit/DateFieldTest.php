<?php

use Carbon\Carbon;
use Humweb\Table\Fields\Date;

afterEach(fn () => Carbon::setTestNow());

it('leaves an empty date empty instead of showing today', function ($value) {
    Carbon::setTestNow('2026-12-10 12:00:00');

    expect(Date::make('Finished', 'finished_at')->transform($value))->toBeNull();
})->with([
    'null'         => [null],
    'empty string' => [''],
]);

it('formats a present date', function () {
    Carbon::setTestNow('2026-12-10 12:00:00');

    expect(Date::make('Finished', 'finished_at')->transform('2026-12-07 10:00:19'))->toBe('2026-12-07')
        ->and(Date::make('Finished', 'finished_at')->dateFormat('m/d/Y')->transform('2026-12-07 10:00:19'))->toBe('12/07/2026');
});
