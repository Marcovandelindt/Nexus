<?php

declare(strict_types=1);

arch('PlayStation module uses strict types')
    ->expect('App\Modules\PlayStation')
    ->toUseStrictTypes();

arch('PlayStation module controllers are final')
    ->expect('App\Modules\PlayStation\Controllers')
    ->toBeFinal();

arch('PlayStation module models are final')
    ->expect('App\Modules\PlayStation\Models')
    ->toBeFinal();
