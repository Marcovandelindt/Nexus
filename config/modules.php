<?php

declare(strict_types=1);
use App\Modules\Music\Providers\MusicServiceProvider;
use App\Modules\News\Providers\NewsServiceProvider;
use App\Modules\PlayStation\Providers\PlayStationServiceProvider;
use App\Modules\Series\Providers\SeriesServiceProvider;

return [
    // Register modules here. Each entry requires:
    //   provider   - The module's ServiceProvider class.
    //   installed  - Whether schema and code are present. Always load migrations when true.
    //   enabled    - Whether runtime functionality is active. Requires installed = true.
    //   depends_on - Declared dependencies: ['module_key' => 'required'|'optional'].

    // 'smart_home' => [
    //     'provider'   => App\Modules\SmartHome\Providers\SmartHomeServiceProvider::class,
    //     'installed'  => true,
    //     'enabled'    => env('MODULE_SMART_HOME_ENABLED', true),
    //     'depends_on' => [],
    // ],

    'music' => [
        'provider' => MusicServiceProvider::class,
        'installed' => true,
        'enabled' => env('MODULE_MUSIC_ENABLED', true),
        'depends_on' => [],
    ],

    'playstation' => [
        'provider' => PlayStationServiceProvider::class,
        'installed' => true,
        'enabled' => env('MODULE_PLAYSTATION_ENABLED', true),
        'depends_on' => [],
    ],

    'news' => [
        'provider' => NewsServiceProvider::class,
        'installed' => true,
        'enabled' => env('MODULE_NEWS_ENABLED', true),
        'depends_on' => [],
    ],

    'series' => [
        'provider' => SeriesServiceProvider::class,
        'installed' => true,
        'enabled' => env('MODULE_SERIES_ENABLED', true),
        'depends_on' => [],
    ],

    'movies' => [
        'provider' => \App\Modules\Movies\Providers\MoviesServiceProvider::class,
        'installed' => true,
        'enabled' => env('MODULE_MOVIES_ENABLED', true),
        'depends_on' => [],
    ],
];
