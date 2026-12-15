<?php

declare(strict_types=1);

arch('shared layer has no dependencies on Core or Modules')
    ->expect('App\Shared')
    ->not->toUse('App\Core')
    ->not->toUse('App\Modules');

arch('Core contracts do not expose module-specific types')
    ->expect('App\Core\Integrations\Contracts')
    ->not->toUse('App\Modules');

arch('Core timeline contracts do not expose module-specific types')
    ->expect('App\Core\Timeline\Contracts')
    ->not->toUse('App\Modules');

arch('application uses strict types')
    ->expect('App')
    ->toUseStrictTypes();

arch('controllers are final or abstract')
    ->expect('App\Http\Controllers')
    ->toBeFinal()
    ->ignoring('App\Http\Controllers\Controller');

arch('value objects are final and readonly')
    ->expect('App\Shared\ValueObjects')
    ->toBeFinal()
    ->toBeReadonly();
