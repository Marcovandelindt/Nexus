<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use RuntimeException;

final class ModuleRegistryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /** @var array<string, mixed> $rawModules */
        $rawModules = config('modules', []);

        $modules = $this->parseRegistry($rawModules);

        $this->detectCycles($modules);
        $this->registerInstalledModules($modules);
    }

    /**
     * @param  array<string, mixed>  $raw
     * @return array<string, array{provider: class-string<ServiceProvider>, installed: bool, enabled: bool, depends_on: array<string, 'required'|'optional'>}>
     */
    private function parseRegistry(array $raw): array
    {
        $parsed = [];

        foreach ($raw as $key => $entry) {
            if (! is_array($entry)) {
                throw new RuntimeException("Module '{$key}' registry entry must be an array.");
            }

            foreach (['provider', 'installed', 'enabled', 'depends_on'] as $field) {
                if (! array_key_exists($field, $entry)) {
                    throw new RuntimeException("Module '{$key}' is missing required field '{$field}'.");
                }
            }

            if (! is_string($entry['provider']) || ! class_exists($entry['provider'])) {
                throw new RuntimeException("Module '{$key}' provider must be a valid class name.");
            }

            if (! is_bool($entry['installed']) || ! is_bool($entry['enabled'])) {
                throw new RuntimeException("Module '{$key}' installed and enabled must be boolean.");
            }

            if (! is_array($entry['depends_on'])) {
                throw new RuntimeException("Module '{$key}' depends_on must be an array.");
            }

            foreach ($entry['depends_on'] as $dep => $strength) {
                if (! is_string($dep) || ! is_string($strength)) {
                    throw new RuntimeException("Module '{$key}' depends_on keys and values must be strings.");
                }

                if ($strength !== 'required' && $strength !== 'optional') {
                    throw new RuntimeException("Module '{$key}' dependency '{$dep}' must be 'required' or 'optional'.");
                }
            }

            /** @var class-string<ServiceProvider> $provider */
            $provider = $entry['provider'];

            /** @var array<string, 'required'|'optional'> $dependsOn */
            $dependsOn = $entry['depends_on'];

            $parsed[$key] = [
                'provider' => $provider,
                'installed' => $entry['installed'],
                'enabled' => $entry['enabled'],
                'depends_on' => $dependsOn,
            ];
        }

        $keys = array_keys($parsed);

        foreach ($parsed as $key => $config) {
            foreach (array_keys($config['depends_on']) as $dep) {
                if (! in_array($dep, $keys, true)) {
                    throw new RuntimeException("Module '{$key}' declares unknown dependency '{$dep}'.");
                }
            }
        }

        return $parsed;
    }

    /**
     * @param  array<string, array{provider: class-string<ServiceProvider>, installed: bool, enabled: bool, depends_on: array<string, 'required'|'optional'>}>  $modules
     */
    private function detectCycles(array $modules): void
    {
        /** @var array<string, true> $visited */
        $visited = [];
        /** @var list<string> $stack */
        $stack = [];

        $visit = null;
        $visit = function (string $key) use (&$visit, $modules, &$visited, &$stack): void {
            if (in_array($key, $stack, true)) {
                throw new RuntimeException("Circular dependency detected involving module '{$key}'.");
            }

            if (array_key_exists($key, $visited)) {
                return;
            }

            $stack[] = $key;

            foreach (array_keys($modules[$key]['depends_on']) as $dep) {
                /** @var callable(string): void $visit */
                $visit($dep);
            }

            array_pop($stack);
            $visited[$key] = true;
        };

        foreach (array_keys($modules) as $key) {
            /** @var callable(string): void $visit */
            $visit($key);
        }
    }

    /**
     * @param  array<string, array{provider: class-string<ServiceProvider>, installed: bool, enabled: bool, depends_on: array<string, 'required'|'optional'>}>  $modules
     */
    private function registerInstalledModules(array $modules): void
    {
        foreach ($modules as $key => $config) {
            if (! $config['installed']) {
                continue;
            }

            foreach ($config['depends_on'] as $dep => $strength) {
                if ($strength !== 'required') {
                    continue;
                }

                $dep_config = $modules[$dep] ?? null;

                if ($dep_config === null || ! $dep_config['installed'] || ! $dep_config['enabled']) {
                    throw new RuntimeException(
                        "Module '{$key}' requires module '{$dep}' to be installed and enabled."
                    );
                }
            }

            $this->app->register($config['provider']);
        }
    }

    public function boot(): void {}
}
