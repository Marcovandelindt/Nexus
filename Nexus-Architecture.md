# Nexus — Architecture & Engineering Guidelines

> **Document type:** Technical architecture baseline  
> **Status:** Initial proposal
> **Revision:** 6  
> **Last updated:** 15 December 2026  
> **Primary goal:** Build a personal, extensible data platform that collects, stores, connects, explores and visualizes information from the user's digital and physical environment.

---

## 1. Vision and architectural principles

Nexus is a personal data platform, not merely a dashboard or a collection of unrelated feature pages.

The application should make it possible to:

1. Collect data from external services, APIs, files, smart-home devices and manual input.
2. Preserve useful source data and historical records.
3. Normalize data into consistent internal concepts.
4. Connect related entities and events across domains.
5. Explore information through configurable charts, tables, timelines and other visualizations.
6. Automate repeatable imports, synchronization and reactions to events.
7. Add new modules without having to redesign the entire application.

The architecture should support long-term growth without requiring speculative complexity on day one.

### 1.1 Core principles

- **Modular monolith first.** One deployable Laravel application with explicit module boundaries. Do not start with microservices.
- **Modules own their domain.** A module owns its business rules, application use cases, persistence decisions and user-facing features.
- **Keep the HTTP layer thin.** Controllers translate HTTP requests into application use cases. They do not contain business workflows.
- **Separate writes from reads where useful.** Commands perform changes; query services prepare data for display and analysis. This is a pragmatic CQRS-inspired approach, not a requirement to build two separate systems.
- **Preserve provenance.** Collected data should retain where it came from, when it was collected and how it was transformed.
- **Historical data matters.** Avoid overwriting measurements or events when the product needs historical analysis.
- **Integrations are replaceable adapters.** Domain code should not depend directly on Home Assistant, Spotify, a vendor SDK or a particular HTTP API.
- **Prefer explicit contracts.** Modules communicate through documented interfaces, events and stable identifiers rather than reaching into each other's internals.
- **Build for observability.** Imports, jobs, API calls and automation runs must be inspectable and diagnosable.
- **Security and privacy by default.** Credentials, tokens and personal data must be protected.
- **Do not abstract without a use case.** Avoid generic frameworks, repositories and plugin systems until real requirements justify them.

### 1.2 What this architecture is not

Nexus should not initially be:

- A microservice ecosystem.
- A generic enterprise platform for multiple unrelated customers.
- An unrestricted plugin marketplace.
- An event-sourcing implementation for every database table.
- A data warehouse that copies every field from every provider forever.
- A collection of empty modules created only to make the folder structure look complete.

The system should evolve from real modules and real data sources.

---

## 2. Recommended technology baseline

The versions below are a starting baseline, not a reason to upgrade blindly. Confirm compatibility of the hosting environment, Composer dependencies, database drivers and frontend packages before locking versions.

| Area | Recommended choice | Notes |
|---|---|---|
| Language | PHP 8.6 where the complete dependency stack supports it | PHP 8.6 is the latest stable PHP branch as of this document date. If a critical dependency or host is not ready, use the latest supported PHP 8.5 patch temporarily. |
| Framework | Laravel 13.x | Use the current supported Laravel major and follow its upgrade guides. |
| Dependency management | Composer 2 | Commit `composer.lock`; use constrained dependencies. |
| Database | PostgreSQL | Strong relational model, JSONB when appropriate, robust indexing and analytical query options. |
| Time-series extension | TimescaleDB only if justified | Start with PostgreSQL tables and evaluate partitioning/TimescaleDB when measurement volume or query patterns require it. |
| Cache / queues | Redis | Cache, queue backend, rate limiting and short-lived coordination where useful. |
| Frontend build | Vite | Standard asset pipeline integrated with Laravel. |
| CSS | Dart Sass / SCSS | Use Sass modules (`@use`, `@forward`), not legacy Sass `@import`. |
| JavaScript | Modern JavaScript with ES modules | Add TypeScript if frontend complexity justifies the extra type system. |
| Visualization | Apache ECharts | Broad chart support, interaction, time-series and large-data visualization. D3.js can be introduced for custom visualizations. |
| Testing | Pest | Required for feature, unit and architecture tests; PHPUnit is its underlying test engine. |
| Static analysis | PHPStan with Larastan | Run at a strict level and increase strictness as the codebase matures. |
| Formatting | Laravel Pint | Automate formatting in local development and CI. |
| Browser tests | Playwright | Browser behavior, accessibility and CSP regression tests. |
| Local environment | DDEV | Standard local environment; commit reproducible project configuration. |

### 2.1 PHP version policy

- Prefer the latest stable PHP release that is supported by Laravel and all required dependencies.
- As of 15 December 2026, PHP 8.6 is the latest stable branch.
- Do not assume every package, extension or hosting provider supports a just-released PHP version immediately.
- Verify compatibility with `composer check-platform-reqs`, Composer dependency resolution and the deployment environment.
- Define the supported PHP version in `composer.json` and in CI.
- Upgrade PHP deliberately and run the complete test suite, static analysis and integration tests.

Example `composer.json` platform requirement (adjust to the version actually deployed):

```json
{
    "require": {
        "php": "^8.6"
    }
}
```

If PHP 8.6 is not supported by a required dependency, use a compatible supported branch such as PHP 8.5 and document the reason. Do not use an unsupported PHP branch just to satisfy an old host.

### 2.2 PHP coding standards

Follow the current PHP-FIG coding-style standard, **PER Coding Style 3.1**, which supersedes PSR-12. Also follow:

- PSR-1: Basic Coding Standard.
- PSR-4: Autoloading Standard.
- PSR-3: Logger Interface where interoperability is needed.
- PSR-11: Container Interface when writing framework-independent container integrations.
- PSR-14: Event Dispatcher concepts where a framework-independent event contract is useful.
- PSR-7 / PSR-17 only when interoperating with libraries that use those HTTP message standards.

Laravel already provides framework-specific implementations for many concerns. Do not add abstractions solely to reproduce a PSR that Laravel already handles.

General PHP rules:

- Use strict typing in application PHP files: `declare(strict_types=1);`.
- Use typed properties, parameter types and return types.
- Prefer immutable value objects for values that should not change.
- Use enums for finite, stable sets of values.
- Prefer constructor injection over resolving services from facades deep inside domain logic.
- Keep methods focused and classes cohesive.
- Avoid `mixed` unless the boundary genuinely accepts arbitrary data; validate and normalize it as early as possible.
- Avoid static service locators and global state.
- Use exceptions for exceptional failures, not ordinary branching.
- Use named arguments where they materially improve clarity, not everywhere.
- Do not create interfaces for every class. Introduce interfaces at meaningful boundaries, especially external integrations and module contracts.

### 2.3 Code language — English only (mandatory)

All first-party source code must be written in English at all times. This rule applies to every module, Core, Shared, frontend code, scripts and tests.

- Use English for class names, methods, variables, constants, namespaces and file names.
- Use English for database tables, columns, configuration keys and API field names.
- Write comments, PHPDoc, technical documentation and architecture decision records in English.
- Write test names, exception messages and log messages in English.
- Write Git commit messages in English.
- User-facing translations and imported external data are exempt; preserve original external identifiers and payloads where required for interoperability and provenance.
- Apply the same rules to AI-generated code and examples.

---

## 3. Application architecture: modular monolith

Nexus should be a modular monolith. This gives the project a clear internal architecture while keeping development, deployment and debugging manageable for one developer.

### 3.1 High-level request flow

A typical web request should follow this path:

```text
Browser
  |
  v
Route
  |
  v
Middleware / Authentication / Authorization
  |
  v
Form Request (validation and request authorization)
  |
  v
Thin Controller
  |
  v
Application Use Case / Action
  |
  +------> Domain Services / Value Objects / Policies
  |
  +------> Module-owned Persistence (Eloquent / Query)
  |
  +------> Events / Jobs (when asynchronous work is appropriate)
  |
  v
Response DTO / API Resource / View Model
  |
  v
JSON response or Blade view
```

The controller is an entry point, not the place where the workflow lives.

### 3.2 Suggested top-level structure

The structure below is a target convention. Start with the parts needed by the first module; do not generate empty directories for every possible future feature.

```text
app/
├── Core/
│   ├── Identity/
│   ├── Settings/
│   ├── Navigation/
│   ├── Dashboard/
│   ├── Support/
│   ├── Modules/
│   ├── Integrations/
│   │   ├── Contracts/
│   │   ├── Application/
│   │   ├── Domain/
│   │   └── Infrastructure/
│   ├── Timeline/
│   └── Relationships/
│
├── Modules/
│   ├── Integrations/
│   │   ├── Contracts/
│   │   ├── routes/
│   │   ├── resources/
│   │   ├── database/
│   │   ├── Application/
│   │   ├── Domain/
│   │   ├── Infrastructure/
│   │   ├── Http/
│   │   └── Providers/
│   │
│   └── [FutureModule]/
│       ├── Contracts/
│       ├── routes/
│       ├── resources/
│       ├── database/
│       ├── Application/
│       ├── Domain/
│       ├── Infrastructure/
│       ├── Http/
│       └── Providers/
│
├── Shared/
│   ├── Contracts/
│   ├── Events/
│   ├── Exceptions/
│   └── ValueObjects/
│
└── Providers/

bootstrap/
config/
database/
├── migrations/
├── factories/
└── seeders/

resources/
├── views/
├── js/
└── scss/

routes/
tests/
├── Feature/
├── Unit/
├── Architecture/
└── Browser/
```

Each Core capability follows the same layered convention shown for Integrations: `Contracts/` is public; `Application/`, `Domain/`, `Infrastructure/` and any other implementation namespaces are internal. Create layers only when needed. The composition root wires implementations to contracts.

Module-owned routes, views and migrations live inside the module. Core infrastructure retains Laravel’s conventional directories. Tests and frontend assets may be module-local; Vite entry points and shared design tokens remain centrally managed.

### 3.3 Module responsibilities

A module should own a coherent business capability, not simply a technical layer.

Examples of possible future modules:

- Integrations: optional management UI for Core-owned connection and sync infrastructure; domain-specific provider adapters belong to their consuming modules.
- There is no separate DataPlatform module: domain modules own ingestion, normalization and provenance; Core owns generic integration infrastructure and cross-domain projections.
- Smart Home: devices, areas, entities, measurements and home-automation workflows.
- Personal: tasks, notes, calendar-like records and personal organization.
- Digital Life: media, games and digital collections.
- Analytics: saved analyses, reusable metrics and visualization configuration.
- Automation: triggers, conditions, actions and execution history.

These are examples, not a mandatory roadmap. Add a module only when there is a real feature to build.

### 3.4 Module boundaries

A module may use:

- Its own Eloquent models and database tables.
- Its own application actions / use cases.
- Its own domain services and value objects.
- Its own controllers, requests, resources and views.
- Its own jobs, events and listeners.
- Its own integration adapters, if it owns the consuming domain stream.

A module must not casually:

- Import another module's internal Eloquent models.
- Query another module's tables directly.
- Call another module's private service classes.
- Modify another module's database records without going through its public application contract.

When another module needs information, prefer Core-owned capabilities or projections; public module contracts require the dependency rules in 3.8.

### 3.5 Avoid a giant Shared folder

`Shared` is for concepts genuinely used across multiple modules and stable enough to be shared. It must not become a dumping ground for code that does not have an obvious home.

A concept should remain in its owning module until there is a real second consumer and a stable shared meaning.

### 3.6 Module registration and lifecycle

Use `config/modules.php` as the explicit composition registry. Register one `ModuleRegistryServiceProvider` in `bootstrap/providers.php`. Adding a module requires one registry entry, not changes to central route or navigation files.

**Lifecycle states**

- `installed`: code and schema are present. Always register the provider and load its migrations.
- `enabled`: runtime functionality is available. Requires `installed` to be true.
- Installed but disabled: retain schema and historical data; do not register runtime bindings or contributions.
- Uninstalled: do not register the provider. Uninstalling or deleting historical data is a separate explicit operation.

```php
// config/modules.php
return [
    'music' => [
        'provider' => App\Modules\Music\Providers\MusicServiceProvider::class,
        'installed' => true,
        'enabled' => env('MODULE_MUSIC_ENABLED', true),
        'depends_on' => [],
    ],
];
```

The registry provider validates all entries and dependencies, then registers every installed provider in dependency order. All providers finish `register()` before boot contributions run. No filesystem discovery or implicit dependency resolution.

```php
final class MusicServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! config('modules.music.enabled')) {
            return;
        }

        $this->app->bind(MusicQueries::class, DatabaseMusicQueries::class);
    }

    public function boot(): void
    {
        // This provider is registered for every installed module.
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if (! config('modules.music.enabled')) {
            return;
        }

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'music');
        // Register runtime contributions through Core registries.
    }
}
```

**Runtime contributions**

- Routes and views use stable module namespaces.
- Commands, listeners, navigation, widgets and integration handlers are registered explicitly through typed Core registries where applicable.
- Scheduled tasks use Laravel's scheduler resolution lifecycle, stable names and overlap protection.
- Disable automatic discovery of module listeners or otherwise ensure discovery respects module state.

**Disabling a module**

- Stop new dispatches and drain or safely cancel queued jobs; jobs must check availability at execution time.
- Rebuild configuration and route caches and restart long-lived workers.
- Preserve historical projections; live reference resolution may return unavailable.
- Never roll back migrations merely to disable a module.
- Test enabled and disabled boot paths, including `migrate:fresh` with installed modules disabled.

V1 uses deployment/configuration changes, not live UI toggles. A disabled module is not a security boundary.

### 3.7 Explicit public module surface

A module exposes only `App\Modules\<Module>\Contracts\` to other modules, subject to the dependency rules in 3.8.

**Public contracts**

- Interfaces, immutable DTOs, published event schemas and stable identifiers.
- No Eloquent models, query builders, controllers or provider SDK types.
- The owning module binds interfaces to implementations and documents compatibility and event semantics.

**Core capability surface**

- Modules may import only `App\Core\<Capability>\Contracts\` from Core.
- The same restriction applies between distinct Core capabilities. Implementations are private; the composition root may wire them explicitly.
- Core contracts must not expose internal implementation types or module-specific types.

**Internal ports**

- `Domain/Ports/` contains internal abstractions such as persistence ports.
- Infrastructure implements these ports; other modules may not import them.
- All namespaces outside the public Contracts namespace are private to the module, except provider registration by the composition root.

**Enforcement**

Pest architecture tests are mandatory. For example:

```php
arch('music domain is private')
    ->expect('App\Modules\Music\Domain')
    ->not->toBeUsedIn('App\Modules\Gaming');
```

- Generate equivalent checks for every module pair and every private namespace, and for every Core capability against modules and other capabilities. For example:

```php
arch('core integration implementation is private')
    ->expect('App\Core\Integrations\Application')
    ->not->toBeUsedIn('App\Modules');
```

- Enforce a namespace allowlist for cross-boundary imports (including fully qualified references), so newly introduced private namespaces are not accidentally exposed. Test the checks with deliberately forbidden dependencies.
- Check Core and Shared dependency direction and verify imports against declared dependencies.
- Review or test database access separately; namespace checks cannot detect raw SQL.
- Run these checks in CI. Validate example APIs against the installed Pest version.

### 3.8 Dependency direction

**Allowed direction**

- Shared depends on neither Core nor modules.
- Core may depend on Shared, never concrete modules or their contracts.
- Modules may depend on Shared and public Core capability contracts only; no imports of Core implementation classes.
- The composition root may reference concrete module providers solely for registration.

**Between modules**

- Default: no direct imports. Prefer Core-owned capabilities and projections.
- Importing a module-specific public event schema is a declared dependency, even if communication is asynchronous.
- Synchronous public-contract dependencies require an ADR and explicit declaration.
- No imports of private namespaces, direct cross-module table queries or circular dependencies.

Declare dependencies in `depends_on`, keyed by stable module key, with values `required` or `optional`, e.g. `'depends_on' => ['music' => 'optional']`. An empty array means no dependencies.

- Required: the dependency must be installed and enabled before the consumer can be enabled.
- Optional: the consumer must function without the capability. Do not resolve unavailable bindings or invoke missing classes; isolate optional integration code.
- Validate known keys, lifecycle states, and acyclicity of all declared edges at bootstrap and in CI.
- Event feedback loops are prohibited even when the static dependency graph is acyclic.

Core discovers capabilities through registrations, never by importing module classes.

---

## 4. Controllers and application logic

One of the main goals is to avoid the large controllers that became difficult to maintain in Pulse.

### 4.1 Controller responsibilities

A controller should generally:

1. Receive the HTTP request.
2. Rely on middleware and Form Requests for authentication, authorization and validation.
3. Call one application action or use case.
4. Return a view, redirect or API resource.

A controller should not:

- Contain multi-step business workflows.
- Perform complex calculations.
- Coordinate several integrations.
- Contain large database query chains.
- Perform file parsing or external API synchronization.
- Decide domain rules.
- Build complex chart datasets inline.

Example of a thin controller:

```php
<?php

declare(strict_types=1);

namespace App\Modules\SmartHome\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\SmartHome\Application\Queries\GetDeviceOverview;
use App\Modules\SmartHome\Http\Requests\DeviceOverviewRequest;
use Illuminate\Contracts\View\View;

final class DeviceOverviewController extends Controller
{
    public function __invoke(
        DeviceOverviewRequest $request,
        GetDeviceOverview $query,
    ): View {
        $overview = $query->handle(
            deviceId: $request->validated('device_id'),
        );

        return view('smart-home.devices.overview', [
            'overview' => $overview,
        ]);
    }
}
```

This is an illustrative convention. Use Laravel's routing and dependency injection naturally; do not force every controller into a single-action class if a small resource controller is clearer.

### 4.2 Form Requests

Use Form Request classes for HTTP input validation and request-level authorization.

Example:

```php
<?php

declare(strict_types=1);

namespace App\Modules\SmartHome\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class DeviceOverviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'device_id' => ['required', 'string', 'max:150'],
        ];
    }
}
```

Do not pass the entire request object into domain services. Pass validated, typed input.

### 4.3 Actions / use cases

Use an Action or Use Case class for a discrete application operation.

Examples:

- `ConnectIntegration`
- `RunIntegrationSync`
- `ImportMeasurements`
- `CreateDevice`
- `GetDeviceHistory`
- `BuildEnergyConsumptionReport`

An action coordinates the steps of a use case. It should not become a new giant class containing every operation in a module.

Example:

```php
<?php

declare(strict_types=1);

namespace App\Core\Integrations\Application\Actions;

use App\Core\Integrations\Contracts\SyncOrchestrator;

final readonly class RunIntegrationSync
{
    public function __construct(
        private SyncOrchestrator $orchestrator,
    ) {
    }

    public function handle(string $streamId): void
    {
        $this->orchestrator->run($streamId);
    }
}
```

Use a clear naming convention and keep each action focused. Some actions return a result DTO; others return `void`.

### 4.4 Domain services

A domain service contains business rules that do not naturally belong to a single entity or value object.

Examples:

- Calculate a normalized measurement.
- Determine whether a device state transition is valid.
- Calculate a metric from a defined set of measurements.
- Resolve a domain-specific matching rule.

Do not create a generic `Service` class for every model. A service should represent a meaningful operation or domain concept.

### 4.5 Query services

Read operations can use dedicated query classes when they involve complex filtering, aggregation, joins or visualization preparation.

Examples:

- `GetDeviceHistory`
- `GetMonthlyEnergySummary`
- `GetListeningTrends`
- `GetDataSourceHealth`

Query services should return predictable DTOs or view models rather than leaking complicated query-builder details into controllers and Blade templates.

### 4.6 Repositories: use selectively

Do not automatically create a repository interface and implementation for every Eloquent model. That often adds indirection without meaningful value.

Use a repository when:

- The domain needs a persistence abstraction independent of Eloquent.
- Several persistence operations form a meaningful aggregate boundary.
- The storage implementation may realistically change.
- A repository provides a useful domain-specific API.

For straightforward Laravel CRUD and reporting queries, Eloquent and dedicated query classes are usually sufficient.

---

## 5. Data architecture

Data is the central value of Nexus. The data model must support different source types without forcing every domain into one generic table.

### 5.1 Separate source data from domain data

A robust ingestion flow should distinguish:

1. **Source payload:** what the external system sent.
2. **Normalized data:** the internal representation after validation and mapping.
3. **Domain records:** the meaningful entities, events or measurements owned by a module.
4. **Derived data:** calculated metrics, summaries or aggregates.

Do not store every provider's payload as if it were already a clean internal domain model.

### 5.2 Provenance

For imported or synchronized data, preserve enough metadata to answer:

- Which integration or source produced this record?
- What external identifier did the provider use?
- When did the provider say the event occurred?
- When did Nexus receive it?
- When was it last synchronized?
- Which transformation or mapping version was applied?
- Is the record current, stale, deleted remotely or invalid?

Suggested shared metadata fields, where appropriate:

```text
id
source_connection_id
external_id
occurred_at
observed_at
ingested_at
updated_at
payload_hash
schema_version
```

Do not add all these fields to every table by default. Apply them where provenance and synchronization matter.

### 5.3 Raw payload storage

Raw payload storage is useful for debugging, reprocessing and mapping changes, but it has privacy and storage costs.

Guidelines:

- Store raw payloads only when there is a clear operational or analytical benefit.
- Encrypt sensitive payloads or exclude secrets before persistence.
- Apply retention policies.
- Avoid duplicating large payloads unnecessarily.
- Never store access tokens, passwords or authorization headers inside raw request logs.
- Keep the raw payload separate from normalized domain tables.
- Record parsing failures with safe diagnostic metadata.

### 5.4 Entity, event and measurement concepts

Nexus will likely handle several data shapes:

**Entities** represent things that exist or can be referenced:
- A smart-home device.
- A room.
- A media item.
- A game.
- An integration connection.

**Events** represent something that happened at a point in time:
- A device changed state.
- A song was played.
- A file was imported.
- A synchronization completed.
- A task was completed.

**Measurements** represent a value observed at a time:
- Temperature: 20.8 °C.
- Humidity: 54%.
- Energy usage: 0.42 kWh.
- Power: 180 W.

These concepts may have shared metadata, but they should not all be collapsed into one universal `data` table.

### 5.5 Time and units

- Store timestamps in UTC.
- Convert to the user's configured timezone for display.
- Preserve the original timezone or offset when it is semantically important.
- Use explicit units for measurements.
- Store numeric values in suitable decimal/numeric types when precision matters.
- Do not assume all measurements are interchangeable because they are numeric.
- Define how missing, null, estimated and invalid values are represented.
- Make aggregation windows and timezone boundaries explicit.

### 5.6 PostgreSQL and time-series data

Start with PostgreSQL. It is suitable for the initial application and can handle a substantial amount of structured data.

For measurement tables:

- Index by entity and timestamp.
- Use appropriate composite indexes based on actual queries.
- Consider table partitioning if data volume and retention needs justify it.
- Evaluate TimescaleDB only after measuring real ingestion volume, retention requirements and query performance.
- Avoid premature use of a separate time-series database.

### 5.7 Data retention and deletion

Nexus is a personal archive, but indefinite retention should not be assumed for every data type.

Define retention per source and data category:

- Keep historical records where they provide long-term value.
- Allow deletion of imported records and source connections.
- Document what happens when an external account is disconnected.
- Distinguish deleting a connection from deleting its imported history.
- Provide export paths for important user-owned data.
- Keep backups encrypted and test restoration.

### 5.8 Cross-domain identity, timeline and relationships

Domain tables remain authoritative. Core owns the reference format, timeline projection and relationship index. Define contracts in Phase 0; implement only what the first vertical slice needs.

**Identity and references**

- Every internally identified entity uses a stable ULID (26-character canonical lowercase representation), including Core entities.
- Provider IDs remain separate provenance fields; imports map external identities to internal ULIDs.
- `EntityReference` is an immutable value object with `module`, `type` and `id` fields.
- Canonical serialization: `music:play:01arz3ndektsv4rrffq69g5fav`.
- Module and type keys are stable lowercase identifiers, independent of PHP classes and tables. Validate keys and ULIDs; disallow delimiters within components. Normalize valid ULIDs to lowercase at input boundaries before storage, lookup, comparison or serialization.
- Modules register Core-owned resolver implementations. Resolve in batches and return public summaries, never Eloquent models.

**Core-owned tables (logical schema)**

| Table | Essential columns / constraints |
|---|---|
| `core_timeline_entries` | ULID id, module, entity_type, entity_id, occurrence_key, event_type, occurred_at, ended_at (nullable), recorded_at, title, summary_metadata, projection_version; unique (module, entity_type, entity_id, occurrence_key); index (occurred_at, id) |
| `core_entity_links` | ULID id, source_module/type/id, target_module/type/id, relation_type, origin, evidence_metadata, created_at; unique directed endpoint pair + relation_type + origin; indexes for both endpoints |

**Timeline semantics**

- Use UTC and distinguish occurrence time from import time.
- Represent durations and overlapping intervals.
- Store a minimal read projection, not a copy of every domain field.
- A link is a typed assertion (manual, imported or derived), not proof of causation. Temporal proximity alone does not establish a relationship.

**Consistency and lifecycle**

- Modules publish committed changes or call a Core-owned projection port.
- Use idempotent upserts, stable occurrence keys and revision checks for late arrivals and corrections.
- Erasure removes relevant projections and links; disabling preserves history but may make live resolution unavailable.
- No polymorphic foreign keys to arbitrary domain tables. Validate through resolvers and reconcile dangling references without treating disabled modules as deleted.
- Provide rebuild/backfill commands and test deterministic rebuilds. Preserve manual links during timeline rebuilds.
- Use a transactional outbox when reliable eventual projection is required.

Start with a reference value object, resolver registry and simple timeline query. Add the relationship table when a concrete use case exists. Avoid a universal entity store or graph database prematurely.

---

## 6. Integration architecture

Integrations should be a first-class architectural concern, because Nexus will rely on external services and devices.

### 6.0 Integration ownership (normative)

**Core/Integrations owns generic infrastructure:**

- Connection identity, encrypted credentials and token refresh coordination.
- Transport utilities, scheduling, locks, retries, cursors and sync-run tracking.
- `core_integration_connections`, `core_integration_streams` and `core_integration_sync_runs`.
- Orchestration through registered Core-owned handler contracts, without importing domain modules.

**Consuming domain modules own:**

- Provider-specific endpoints, mapping, normalization and import use cases.
- Domain persistence and domain-specific raw payloads.
- Domain-specific sync handlers registered through their ServiceProvider.
- Provenance linking connection, stream and external record identity.

Music owns Spotify and Last.fm imports; Fitness owns Strava imports; SmartHome owns Home Assistant imports. The optional Integrations module is a management UI using Core contracts, not an adapter or orchestration owner.

**Shared connections and security**

- One connection may serve several independently scheduled streams, each with its own cursor and owner.
- Shared transport/auth code may move to Core after a real second consumer exists; domain mapping remains local.
- Scope credential access to registered capabilities; no cross-module credential or import-table access.
- Disconnecting a shared connection affects all streams and requires explicit confirmation.
- Authenticate webhooks and route them to the owning registered handler. Disabled modules receive no new work.

### 6.1 Adapter pattern

The rest of Nexus depends on internal contracts rather than provider SDKs. Example layout:

```text
Modules/Music/
├── Contracts/
├── Application/
│   ├── Actions/
│   ├── DTOs/
│   └── Jobs/
├── Domain/
│   ├── Ports/
│   ├── Entities/
│   └── Events/
├── Infrastructure/
│   ├── Providers/
│   │   ├── Spotify/
│   │   └── LastFm/
│   ├── Http/
│   └── Persistence/
│       └── Models/
├── Http/
└── Providers/
```

Adapters translate external data into domain-specific DTOs or commands. The module's sync handler coordinates its adapter and import action.

### 6.2 Integration contracts

Core exposes the orchestration entry point and the handler capability:

```php
namespace App\Core\Integrations\Contracts;

interface SyncOrchestrator
{
    public function run(string $streamId): void;
}

interface SyncHandler
{
    public function sync(SyncContext $context): SyncResult;
}
```

`SyncContext` and `SyncResult` are Core-owned DTOs in this contract namespace. Context carries stream identity, cursor and scoped connection access; result carries counts and the next cursor, not domain models. Core resolves the handler by registered stream key, checks availability, locks the stream and tracks the run. The handler fetches, normalizes and durably persists domain records before returning success. Core advances the cursor only after success; replay after a crash must be safe through idempotent writes.

Provider-specific fetch, connection-test and normalization interfaces remain internal to the owning module. Webhook-only integrations may register a separate capability rather than implementing a polling handler.

### 6.3 Synchronization lifecycle

A typical sync should:

1. Acquire a lock to prevent duplicate concurrent syncs.
2. Load connection configuration and credentials securely.
3. Determine the cursor or time window to request.
4. Call the provider with timeouts and bounded retries.
5. Validate and normalize the response.
6. Persist data idempotently.
7. Update the sync cursor only after successful processing.
8. Record duration, counts, errors and next scheduled run.
9. Dispatch completion events after durable persistence.

### 6.4 Idempotency

External APIs may return the same record more than once. Jobs may retry. Webhooks may be delivered repeatedly.

Therefore:

- Use provider IDs where stable.
- Define a unique key for each imported record.
- Use upserts carefully.
- Make processing safe to repeat.
- Store webhook delivery IDs when available.
- Do not advance sync cursors before records are durably saved.

### 6.5 Rate limits and failures

- Respect provider rate limits.
- Use exponential backoff with jitter for transient failures.
- Do not retry permanent validation or authorization failures endlessly.
- Use per-provider timeouts.
- Track last successful sync separately from last attempted sync.
- Surface connection health and actionable errors in the UI.
- Avoid logging credentials or complete sensitive payloads.

### 6.6 Credentials

- Encrypt API tokens and secrets at rest.
- Use Laravel's encryption facilities or a dedicated secrets manager appropriate to the deployment.
- Never commit secrets to Git.
- Never put secrets in frontend JavaScript.
- Support revocation and reconnection.
- Redact secrets from logs and exception context.

### 6.7 Webhooks

Where providers support webhooks:

- Verify signatures before processing.
- Validate timestamps and replay windows where supported.
- Persist the incoming delivery or a safe receipt record.
- Acknowledge quickly, then process asynchronously.
- Make the handler idempotent.
- Do not assume webhook delivery order.

---

## 7. Events, queues and background processing

Nexus will perform work that should not block an HTTP request.

Examples:

- Import a large data file.
- Synchronize a provider.
- Fetch historical records.
- Recalculate aggregates.
- Process a webhook.
- Generate a report.

### 7.1 Use queues for long-running work

Use Laravel queues and Redis where appropriate.

Jobs should:

- Be small and focused.
- Have explicit timeouts and retry policies.
- Be safe to retry.
- Record failures.
- Avoid serializing large object graphs.
- Pass stable identifiers rather than entire Eloquent models when practical.
- Re-fetch current state when the job executes.

### 7.2 Events for decoupling

Events are useful when one module needs to announce that something happened without knowing which other modules care.

Examples:

- `IntegrationSyncCompleted`
- `MeasurementImported`
- `DeviceStateChanged`
- `DataSourceDisconnected`

Use events for meaningful facts, not every internal method call.

Events should generally be immutable and contain the identifiers and context consumers need.

### 7.3 Transactional consistency

When a database write and an event/job must stay consistent, do not dispatch work before the database transaction has committed.

For important integration pipelines, consider a transactional outbox:

1. Write domain records and an outbox message in the same database transaction.
2. A worker reads unpublished outbox messages.
3. It dispatches the corresponding event/job.
4. Mark the outbox message as published.
5. Make consumers idempotent.

Do not introduce an outbox for every simple event. Use it where losing a message would create data inconsistency.

### 7.4 Scheduling

Use Laravel's scheduler for periodic work. Store provider-specific sync frequency and next-run metadata in the database when users need control over schedules.

Avoid creating a separate cron entry for every integration.

---

## 8. API and frontend architecture

Nexus uses Blade for its primary interface while exposing JSON endpoints for interactive features and integrations.

### 8.1 Frontend approach

Mandatory frontend baseline:

- Laravel Blade for page structure and server-rendered screens.
- JavaScript ES modules for interactive behavior.
- Vite for bundling.
- SCSS for styling.
- ECharts for charts and interactive data exploration.
- Vanilla JavaScript is the default; Alpine.js and Livewire are not part of the baseline.

Do not introduce Alpine.js, Livewire, Vue, React or another frontend framework without a documented architectural decision demonstrating a concrete need. Any approved framework must preserve the separation rules below; inline executable expressions remain prohibited.

### 8.1.1 Blade-first separation (mandatory)

Blade is responsible for server-rendered markup and presentation, SCSS for appearance, and external JavaScript ES modules for browser behavior.

**Blade templates**

- Use Blade components, layouts, slots, escaped output and simple presentation conditions and loops.
- Prepare view data in application queries, controllers or dedicated view models. Do not query databases or implement business workflows in templates.
- Use declarative `data-*` attributes as component hooks and configuration, and semantic HTML and ARIA attributes for accessible states.
- Never embed executable JavaScript in templates: no inline script blocks, `onclick` or other inline event handlers, `javascript:` URLs, or executable framework expressions such as `x-data`, `x-init` and `@click`.
- External script references and Laravel's `@vite` directive are allowed. Non-executable configuration data may be passed through safely escaped data attributes or fetched from JSON endpoints; never interpolate untrusted values into executable code.
- Inline styling remains prohibited under section 9.1.1.

**JavaScript modules**

- Put all first-party browser behavior in external ES modules compiled through Vite.
- Keep DOM interaction, API requests, client-side state and chart initialization outside Blade.
- Use reusable component initializers with scoped DOM queries. Initialize components only when their hooks are present, and avoid duplicate event listeners.
- Keep authoritative validation, authorization and business rules on the server.
- Prefer native HTML behavior where sufficient; do not add JavaScript merely to reproduce native controls.
- Keep components independently testable and handle keyboard interaction, focus and accessible state where relevant.

**Asset ownership**

Shared assets live under the central `resources/` directory. Module-specific assets must live under the owning module's `resources/js/` and `resources/scss/` directories, consistent with section 3. Vite entry points and shared design tokens remain centrally managed. Do not maintain duplicate copies of a component in both locations.

**Build registration**

- Central `resources/js/app.js` explicitly imports module initializers from `../../app/Modules/<Module>/resources/js/index.js` when those files exist. Register initializers with the shared component bootstrap; execute only when the corresponding enabled module markup is present.
- Central `resources/scss/app.scss` explicitly loads module styles using `@use "../../app/Modules/<Module>/resources/scss/index";`. Module SCSS consumes shared tokens through relative Sass imports. Scope styles to module components.
- Adding a module with assets requires explicit central asset imports in addition to its registry entry. The registry controls server runtime contributions, not build-time discovery. Installed but disabled module assets may remain in the compiled bundle; they must not activate runtime behavior or contain secrets.
- Remove imports when uninstalling module source files. Run the Vite production build in CI. Do not duplicate module assets under central `resources/js/modules` or `resources/scss/modules`.

```text
resources/
├── views/          # Shared layouts and Blade components
├── js/
│   ├── app.js      # Vite entry point and component initialization
│   ├── core/
│   ├── components/
│   └── services/
└── scss/          # Shared design system and component styles
```

### 8.1.2 Example: declarative disclosure component

Blade (`resources/views/components/disclosure.blade.php`):

```blade
<div class="disclosure" data-component="disclosure">
    <button type="button" data-disclosure-trigger aria-expanded="false">
        {{ $label }}
    </button>
    <div class="disclosure__content" data-disclosure-content hidden>
        {{ $slot }}
    </div>
</div>
```

JavaScript (`resources/js/components/disclosure.js`):

```javascript
export function initDisclosure(element) {
    const trigger = element.querySelector('[data-disclosure-trigger]');
    const content = element.querySelector('[data-disclosure-content]');

    if (!trigger || !content) return;

    trigger.addEventListener('click', () => {
        content.hidden = !content.hidden;
        trigger.setAttribute('aria-expanded', String(!content.hidden));
    });
}
```

Central Vite entry point (`resources/js/app.js`):

```javascript
import { initDisclosure } from './components/disclosure.js';

const initialized = new WeakSet();

for (const element of document.querySelectorAll('[data-component="disclosure"]')) {
    if (!initialized.has(element)) {
        initDisclosure(element);
        initialized.add(element);
    }
}
```

The shared layout loads the entry point with `@vite`. The example assumes normal deferred module execution on a server-rendered page. If partial navigation is introduced later, define an explicit initialization and cleanup lifecycle rather than adding scripts to templates.

SCSS belongs in a separate component stylesheet and uses the existing design tokens. Never override the native hidden state with conflicting display rules.

### 8.2 API boundaries

- Use route groups and consistent naming.
- Validate input at the boundary.
- Use API Resources or dedicated response DTOs.
- Keep database models out of public API responses.
- Version public or long-lived integration APIs when compatibility requires it.
- Use pagination for potentially large result sets.
- Apply authorization to every data-access endpoint.
- Define consistent error responses.

### 8.3 Data visualization

Visualization should be a core capability, but not every chart should require a bespoke controller.

A good flow:

```text
Visualization configuration
  |
  v
Validated visualization request
  |
  v
Query / metric definition
  |
  v
Dataset builder
  |
  v
Normalized chart DTO
  |
  v
ECharts component
```

A chart DTO should describe labels, series, values, units and optional metadata. Keep chart-specific formatting out of domain calculations.

### 8.4 Large datasets

- Aggregate on the server when the browser does not need every raw record.
- Support date ranges and sensible defaults.
- Use pagination or downsampling for large time-series.
- Cache expensive aggregates where useful.
- Avoid sending thousands of points to the browser if a smaller representative dataset is sufficient.
- Preserve access to detailed data when the user drills down.

---

## 9. SCSS architecture and design tokens

SCSS is the styling language for Nexus. Styling must be consistent and centrally managed.

A central token system is required so that colors, spacing, typography, borders and other design decisions are not scattered throughout component stylesheets.

### 9.1 Core rules

- Use Dart Sass.
- Use Sass modules: `@use` and `@forward`.
- Do not use deprecated Sass `@import`.
- Define design tokens centrally.
- Components must use semantic tokens rather than hardcoded color values.
- Use CSS custom properties for runtime theme switching.
- Keep module-specific styles scoped and organized.
- Avoid deeply nested selectors.
- Do not use IDs as styling hooks.
- Prefer component classes and clear naming conventions.

### 9.1.1 No inline styling (mandatory)

All first-party styling must originate from the SCSS architecture and its compiled stylesheets.

- Never use HTML or Blade `style` attributes, including dynamically generated attributes.
- Never embed `<style>` blocks in templates or inject stylesheets from JavaScript.
- Do not assign ordinary CSS properties directly through JavaScript DOM style APIs or use `cssText`.
- Narrow exception: external JavaScript may call `element.style.setProperty()` only with an explicitly declared component-local CSS custom property and a validated data value (e.g. bounded numeric progress, heatmap intensity or validated data-derived color). SCSS owns all declarations that consume the value. Never pass arbitrary CSS, untrusted strings, URLs or dynamic property names. Do not use this exception for static design tokens or general layout decisions.

```javascript
const progress = Math.min(1, Math.max(0, value));
if (Number.isFinite(progress)) {
    element.style.setProperty('--progress', String(progress));
}
```

```scss
.progress-bar {
    width: calc(var(--progress, 0) * 100%);
}
```
- Express dynamic visual states through CSS classes or data attributes, with the corresponding rules defined in SCSS.
- Use centralized design tokens for colors, typography, spacing and other shared visual decisions.
- Third-party libraries that internally generate inline styles are exempt. This does not permit first-party code to inject inline CSS through library APIs. Data-driven chart rendering and layout managed internally by visualization libraries may use their documented configuration interfaces.

### 9.2 Suggested SCSS structure

```text
resources/scss/
├── app.scss
│
├── abstracts/
│   ├── _index.scss
│   ├── _tokens.scss
│   ├── _functions.scss
│   ├── _mixins.scss
│   └── _breakpoints.scss
│
├── base/
│   ├── _reset.scss
│   ├── _typography.scss
│   ├── _global.scss
│   └── _accessibility.scss
│
├── layout/
│   ├── _app-shell.scss
│   ├── _sidebar.scss
│   ├── _topbar.scss
│   └── _content.scss
│
├── components/
│   ├── _buttons.scss
│   ├── _cards.scss
│   ├── _forms.scss
│   ├── _tables.scss
│   ├── _modals.scss
│   ├── _badges.scss
│   └── _charts.scss
│
└── themes/
    └── _light.scss
```

Only create files when there is actual styling to put in them. The structure can grow with the application.

### 9.3 Central color tokens

Use two layers:

1. **Palette tokens:** raw color values, centrally defined.
2. **Semantic tokens:** meaning-based names used by components.

Components should use semantic tokens such as `--color-surface`, `--color-text-primary` and `--color-border`, not raw hex values.

Example `resources/scss/abstracts/_tokens.scss`:

```scss
@use "sass:map";

// Raw palette: define the project's color values in one place.
$palette: (
    "slate-950": #0b1120,
    "slate-900": #111827,
    "slate-800": #1f2937,
    "slate-700": #334155,
    "slate-500": #64748b,
    "slate-300": #cbd5e1,
    "slate-100": #f1f5f9,
    "white": #ffffff,

    "blue-500": #3b82f6,
    "blue-400": #60a5fa,
    "green-500": #22c55e,
    "amber-500": #f59e0b,
    "red-500": #ef4444,
    "purple-500": #a855f7
);

// Export runtime tokens as CSS custom properties.
// Semantic tokens make themes possible without rewriting components.
:root {
    color-scheme: dark;

    --color-background: #{map.get($palette, "slate-950")};
    --color-surface: #{map.get($palette, "slate-900")};
    --color-surface-raised: #{map.get($palette, "slate-800")};

    --color-text-primary: #{map.get($palette, "slate-100")};
    --color-text-secondary: #{map.get($palette, "slate-300")};
    --color-text-muted: #{map.get($palette, "slate-500")};

    --color-border: #{map.get($palette, "slate-800")};
    --color-border-strong: #{map.get($palette, "slate-700")};

    --color-primary: #{map.get($palette, "blue-500")};
    --color-primary-hover: #{map.get($palette, "blue-400")};

    --color-success: #{map.get($palette, "green-500")};
    --color-warning: #{map.get($palette, "amber-500")};
    --color-danger: #{map.get($palette, "red-500")};
    --color-info: #{map.get($palette, "purple-500")};

    --color-focus-ring: #{map.get($palette, "blue-400")};
}
```

The palette above is an example starting point. The final palette should be chosen as part of the visual design, not treated as a permanent requirement.

### 9.4 Theme switching

CSS custom properties make it possible to change themes at runtime. Dark is the default in `:root` in the shared tokens stylesheet; only the light override needs a separate theme stylesheet. Do not create a redundant dark theme file.

Example `resources/scss/themes/_light.scss`:

```scss
[data-theme="light"] {
    color-scheme: light;

    --color-background: #f8fafc;
    --color-surface: #ffffff;
    --color-surface-raised: #f1f5f9;

    --color-text-primary: #0f172a;
    --color-text-secondary: #334155;
    --color-text-muted: #64748b;

    --color-border: #e2e8f0;
    --color-border-strong: #cbd5e1;

    --color-primary: #2563eb;
    --color-primary-hover: #1d4ed8;

    --color-success: #16a34a;
    --color-warning: #d97706;
    --color-danger: #dc2626;
    --color-info: #7c3aed;

    --color-focus-ring: #2563eb;
}
```

The theme file intentionally overrides semantic CSS properties. Components remain unaware of whether the active theme is light or dark.

### 9.5 Sass module entry point

Example `resources/scss/abstracts/_index.scss`:

```scss
@forward "tokens";
@forward "functions";
@forward "mixins";
@forward "breakpoints";
```

Example component stylesheet:

```scss
@use "../abstracts" as *;

.device-card {
    background: var(--color-surface);
    color: var(--color-text-primary);
    border: 1px solid var(--color-border);
    border-radius: 0.75rem;
    padding: 1rem;

    &:focus-within {
        outline: 2px solid var(--color-focus-ring);
        outline-offset: 2px;
    }
}
```

Using `as *` is acceptable for the project's own carefully controlled abstracts entry point. For third-party Sass libraries, prefer explicit namespaces to avoid name collisions.

### 9.6 No scattered colors

Avoid:

```scss
.card {
    background: #111827;
    color: #f1f5f9;
    border-color: #334155;
}
```

Prefer:

```scss
.card {
    background: var(--color-surface);
    color: var(--color-text-primary);
    border-color: var(--color-border-strong);
}
```

Raw color literals should normally appear only in the central palette and theme definitions. Exceptions may exist for third-party chart libraries or one-off visual data scales, but those should be centralized and documented.

### 9.7 More design tokens

Centralize more than colors:

- Spacing scale.
- Typography sizes and weights.
- Font families.
- Border radii.
- Shadows.
- Z-index layers.
- Transitions.
- Breakpoints.
- Content widths.

Example:

```scss
:root {
    --space-1: 0.25rem;
    --space-2: 0.5rem;
    --space-3: 0.75rem;
    --space-4: 1rem;
    --space-6: 1.5rem;
    --space-8: 2rem;

    --radius-sm: 0.375rem;
    --radius-md: 0.625rem;
    --radius-lg: 0.875rem;

    --font-size-xs: 0.75rem;
    --font-size-sm: 0.875rem;
    --font-size-md: 1rem;
    --font-size-lg: 1.125rem;
    --font-size-xl: 1.5rem;

    --shadow-card: 0 8px 24px rgb(0 0 0 / 0.16);
}
```

### 9.8 Component styling

- Each reusable UI component should have a predictable class naming convention.
- Keep styles for a module in its module stylesheet when they are not shared.
- Do not let module styles redefine global design tokens.
- Avoid selectors that depend on deep DOM structure.
- Keep specificity low.
- Use accessible focus states.
- Support responsive layouts.
- Respect reduced-motion preferences.
- Check color contrast for text and interactive controls.

---

## 10. Database and migration practices

### 10.1 Migrations

- Every schema change must be represented by a migration.
- Never rely on manual production database edits.
- Give migrations descriptive names.
- Keep migrations focused.
- Use indexes based on real query patterns.
- Avoid destructive changes without a safe deployment plan.
- For large tables, consider staged migrations and backfills.
- Test migrations against a clean database.

### 10.1.1 Table naming and ownership

All module-owned tables use a stable snake_case module prefix: `music_tracks`, `music_plays`, `gaming_sessions`, `fitness_activities`. Core-owned tables use `core_` (framework infrastructure tables such as `jobs`, `migrations` and `failed_jobs` are explicit exceptions). Prefix pivot, staging and raw import tables too. Set Eloquent `$table` explicitly where conventions differ. Use concise, unique index and constraint names within PostgreSQL identifier limits. Each module owns its migrations and writes; no cross-module foreign keys or direct joins in domain code. Cross-domain reads use Core projections or public query contracts. Within a module, use normal relational foreign keys and constraints. Renaming a module's display label must not rename its stable key or tables.

### 10.1.2 Internal identifiers

- Use ULID primary keys for all independently identified domain and Core entities. Use Laravel `HasUlids`, `$table->ulid('id')->primary()` and matching `foreignUlid()` columns for internal references.
- Store and compare ULIDs in lowercase. Laravel 13 `HasUlids::newUniqueId()` already returns lowercase; normalize manually assigned and imported internal IDs as well. Test mixed-case input and reference round trips. External provider IDs retain their original semantics. See https://github.com/laravel/framework/blob/13.x/src/Illuminate/Database/Eloquent/Concerns/HasUlids.php.
- Pure pivot tables may use composite keys; Laravel-managed infrastructure tables may retain framework defaults.
- External identifiers are separate fields with appropriate provider/connection uniqueness constraints. Never substitute them for internal IDs.
- Preserve ULIDs across imports, corrections, exports and restores. Do not infer event time from ULID creation time.

### 10.2 Model conventions

- Place module Eloquent models in `Infrastructure/Persistence/Models/`; Core models follow the same persistence convention within their capability.
- `Domain/Entities/` is reserved for framework-independent entities when needed, not Eloquent models.

- Eloquent models represent persistence records, not the entire business layer.
- Keep model methods cohesive and avoid turning models into giant service classes.
- Use casts for known data types.
- Use relationships where they reflect real relational ownership.
- Avoid hidden database queries in loops.
- Watch for N+1 queries and eager-load intentionally.
- Do not serialize Eloquent models directly as long-lived integration contracts.

### 10.3 Transactions

Use database transactions for operations that must succeed or fail together.

Examples:

- Saving an imported batch atomically; Core advances its cursor after durable success (replay must be idempotent).
- Creating a domain record and its related records.
- Persisting an outbox message alongside a domain change.

Keep transactions short. Do not hold a database transaction open while waiting for an external API.

---

## 11. Security and privacy

Nexus may contain sensitive personal data. Security must be part of the design, not a later feature.

- Use Laravel's authentication and authorization mechanisms.
- Require authentication for all private application routes.
- Apply authorization at the use-case or policy boundary, not only by hiding UI controls.
- Protect against CSRF, XSS, SQL injection and insecure direct object references.
- Validate and normalize all external input.
- Escape output by default in Blade.
- Encrypt integration credentials.
- Keep secrets out of logs, frontend bundles and Git.
- Use HTTPS in production.
- Keep dependencies patched and run Composer security audits.
- Rate-limit sensitive endpoints and webhook routes where appropriate.
- Use secure, HttpOnly and SameSite cookies.
- Restrict CORS rather than allowing every origin.
- Back up data securely and test restores.
- Document data export and deletion behavior.
- Keep the application private by default; do not expose Nexus publicly without an explicit security review.

### 11.1 Content Security Policy

Enforce a production CSP via HTTP response headers. Starting policy for a same-origin deployment:

```text
Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; script-src-attr 'none'; style-src-attr 'none'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'; connect-src 'self'; img-src 'self' data:; font-src 'self'
```

- Do not add `unsafe-inline` or `unsafe-eval` to accommodate first-party code. Direct CSSOM custom-property updates are distinct from setting a style attribute string; verify allowed updates in browser tests.
- Validate ECharts rendering, tooltips, theme changes and dynamic custom properties under the actual production policy. Libraries that inject style elements or attribute strings may require configuration changes; do not assume all vendor styling works.
- Use report-only rollout to identify violations, then enforce the policy. Add narrowly scoped source exceptions only for documented requirements (e.g. external images).
- Local Vite HMR may need a separate development-only policy for its server, WebSocket and injected styles. Never deploy that relaxed policy to production.
- CSP supplements source linting and escaping; it does not replace them.

For a personal single-user installation, still implement authorization boundaries cleanly. Single-user does not mean every route can skip access checks.

---

## 12. Testing strategy

Tests are part of the architecture. A module is not complete merely because its happy path works once in the browser.

### 12.1 Test layers

**Unit tests**
- Value objects.
- Domain services.
- Calculations.
- Normalization rules.
- Pure functions.

**Feature tests**
- Routes and controllers.
- Form Request validation.
- Authorization.
- Application actions.
- Database persistence.
- API responses.

**Integration tests**
- Provider adapters.
- HTTP client behavior.
- Webhook verification.
- Queue and event workflows.
- Database transaction behavior.

**Architecture tests**
- Modules do not depend on forbidden internal namespaces.
- Controllers do not contain disallowed dependencies.
- Domain code does not depend on HTTP or Blade.
- Module boundaries remain intact.

**Browser tests**
- Use Playwright for browser tests, including production CSP and module asset initialization.
- Critical user journeys.
- Integration connection screens.
- Data exploration interactions.
- Theme switching and responsive behavior.

### 12.2 External services in tests

- Use Laravel HTTP fakes for provider API tests.
- Do not call real provider APIs in normal CI tests.
- Use fixtures with representative payloads.
- Include malformed, incomplete and unexpected provider responses.
- Test rate limits, timeouts and retry behavior.
- Test duplicate deliveries and idempotency.

### 12.3 Quality gates

A pull request or local completion checklist should include:

```text
[ ] Tests pass
[ ] Static analysis passes
[ ] Code formatting passes
[ ] Migrations run from a clean database
[ ] No secrets or personal tokens are committed
[ ] Module boundaries are respected
[ ] Error handling and logging are appropriate
[ ] UI uses design tokens
[ ] First-party code and technical documentation are in English
[ ] No prohibited inline styles or DOM style assignments; only approved CSS custom-property updates
[ ] Blade contains no inline JavaScript, event handlers or executable framework expressions
[ ] External JavaScript components pass relevant behavior tests
[ ] Accessibility basics are checked
```

Suggested tools:

- Laravel Pint for formatting.
- PHPStan + Larastan for static analysis.
- Pest for automated tests, including mandatory architecture tests.
- Composer audit for dependency vulnerabilities.
- A Sass build in CI to catch invalid SCSS.
- Add source-level lint checks for inline styling in first-party templates and JavaScript; exclude vendor and generated files. Allow only explicit custom-property calls satisfying section 9.1.1; review value validation.
- Add ESLint for first-party ES modules and template-aware source checks for inline scripts, event handlers, executable framework attributes and JavaScript URLs. Allow external asset references and non-executable data only; exclude vendor and generated files.
- Test interactive components and their accessibility states; automated checks supplement manual review.
- Review English naming and prose during code review; automated language checks are supplementary, not proof of compliance.

---

## 13. Logging, monitoring and operational visibility

Nexus should make background processing understandable.

Track:

- Integration sync start and completion.
- Last successful synchronization.
- Imported, updated, skipped and failed record counts.
- Queue job failures.
- API response status and duration.
- Rate-limit events.
- Data validation failures.
- Automation execution history.

Use structured logs with correlation IDs where useful.

Never log:

- Access tokens.
- Passwords.
- Authorization headers.
- Full sensitive payloads without a deliberate, protected diagnostic mechanism.

Provide a basic operational screen eventually:

- Integration health.
- Last sync.
- Queue failures.
- Recent import runs.
- Data-source status.

This is not necessarily the first module to build, but the architecture should make operational metadata available.

---

## 14. Documentation and project governance

Maintain a small set of living documents. They should describe decisions that have actually been made, not speculative features.

Recommended files:

```text
docs/
├── VISION.md
├── ARCHITECTURE.md
├── MODULES.md
├── DATA_MODEL.md
├── INTEGRATIONS.md
├── DEVELOPMENT.md
├── SECURITY.md
├── decisions/
│   ├── 0001-modular-monolith.md
│   ├── 0002-postgresql.md
│   └── 0003-scss-design-tokens.md
└── modules/
    └── [module-name].md
```

### 14.1 Architecture Decision Records (ADRs)

Use short ADRs for decisions that are costly to reverse.

Each ADR should contain:

- Title and date.
- Status: proposed, accepted, superseded or rejected.
- Context.
- Decision.
- Alternatives considered.
- Consequences and trade-offs.

Do not create an ADR for every minor implementation detail.

### 14.2 Module documentation

When a module is started, document:

- Its purpose.
- What it owns.
- What it explicitly does not own.
- Its main data entities.
- Its public application contracts.
- Events it emits and consumes.
- Integrations it uses.
- Important constraints.
- Current limitations.

Update the documentation when the design changes.

---

## 15. Development workflow

A suggested workflow for each module:

1. **Define the problem.** Describe the user need and intended outcome.
2. **Define the module boundary.** Decide what the module owns and what it must not own.
3. **Design the data.** Define entities, relationships, timestamps, provenance and retention.
4. **Design use cases.** List the operations the user can perform and the background work required.
5. **Define contracts.** Identify integration interfaces and cross-module communication.
6. **Implement a vertical slice.** Build one complete path from UI to persistence and back.
7. **Add tests.** Cover business rules, validation, authorization and failure cases.
8. **Add visualization.** Make the collected data useful and explorable.
9. **Review architecture.** Check boundaries, naming, complexity and duplication.
10. **Document the result.** Record the stable decisions and remaining limitations.

Avoid designing every future module in detail before the first one exists.

---

## 16. Suggested initial implementation sequence

This is a technical sequence, not a commitment to build every listed domain.

### Phase 0 — Project foundation

- Create the Laravel application.
- Confirm PHP and database compatibility.
- Configure Composer, Pint, PHPStan/Larastan and tests.
- Configure DDEV, Vite, Dart Sass and Playwright.
- Establish production CSP and test it against the built assets.
- Establish the Blade-first layout, external ES module entry point, component initialization convention and frontend lint checks.
- Establish SCSS design tokens and theme variables.
- Establish authentication and basic application shell.
- Create the first architecture decision records.
- Establish the module registry, public contract convention, dependency checks, table prefixes and integration ownership.
- Define the cross-domain reference and projection contracts before the first import; implement a minimal timeline projection with the first real contributor.

### Phase 1 — First real vertical slice

Choose one small but meaningful data source. Home Assistant is a strong candidate if smart-home integration is available.

Build only enough to demonstrate:

- A connection can be configured securely.
- The connection can be tested.
- Data can be fetched.
- Data can be normalized.
- Data can be persisted with provenance.
- A user can inspect the imported data.
- A history chart can be displayed.
- A failed sync can be diagnosed.

### Phase 2 — Reusable integration capabilities

After the first integration has exposed real requirements:

- Extract genuinely reusable provider contracts.
- Add sync history and health.
- Add idempotency and cursor handling.
- Add retry and scheduling behavior.
- Add a second provider to validate the abstraction.

Do not generalize an integration framework based only on assumptions from the first provider.

### Phase 3 — Data exploration foundation

- Define a chart/query DTO.
- Support date ranges and aggregation.
- Add reusable chart components.
- Add table and detail views.
- Add filtering and drill-down.
- Add saved visualization configuration only when useful.

### Phase 4 — Additional modules

Add modules based on actual personal needs and the data sources that are available.

---

## 17. Anti-patterns to avoid

| Anti-pattern | Preferred approach |
|---|---|
| Controllers with hundreds of lines | Thin controllers calling focused use cases |
| One giant `GeneralService` | Cohesive application actions and domain services |
| Every model gets a repository | Use Eloquent directly unless a repository adds real value |
| Modules query each other's tables | Explicit module contracts and events |
| One generic table for every kind of data | Separate entities, events, measurements and source payloads |
| Every API call happens during page load | Background synchronization and cached/read models where appropriate |
| Raw provider payloads become domain models | Validate and normalize at the integration boundary |
| Non-English source identifiers or technical comments | English-only first-party code and documentation |
| Inline styles, embedded style blocks or arbitrary DOM style assignments | SCSS classes, data attributes, design tokens and approved dynamic custom properties |
| Inline JavaScript, event handlers or executable framework attributes in Blade | Declarative hooks and external ES modules |
| Business logic or database queries in Blade | Prepared view data and application use cases |
| Hardcoded colors throughout SCSS | Central palette and semantic CSS custom properties |
| Sass `@import` | Sass `@use` and `@forward` |
| Build all modules before shipping anything | One complete vertical slice at a time |
| Microservices from the beginning | Modular monolith until there is a measured reason to split |
| Abstract every class pre-emptively | Add abstractions at real boundaries |
| Keep all data forever without policy | Explicit retention, export and deletion rules |
| Trust that jobs run only once | Idempotent jobs and safe retries |

---

## 18. Definition of done for a module

A module can be considered ready for normal use when:

- Its purpose and ownership are documented.
- Its provider registers all contributions; enabled and disabled boot paths are tested.
- Its public Contracts namespace, internal Ports and declared dependencies pass Pest architecture checks.
- Installed-but-disabled migrations run on a clean database; runtime contributions remain absent.
- Internal entity IDs use lowercase ULIDs and Eloquent models follow the persistence layout.
- Core imports respect public capability contracts; module assets build and production CSP tests pass where applicable.
- Its tables use the module prefix and its cross-domain references are stable.
- Integration streams and projection rebuild/deletion behavior are tested where applicable.
- Its data model and migrations are reviewed.
- Controllers contain no meaningful business workflow.
- Validation and authorization are implemented.
- Application use cases are focused and testable.
- Cross-module dependencies use explicit contracts.
- External calls are isolated behind adapters.
- Background work has retry and failure handling.
- Important data retains provenance.
- The UI uses shared SCSS design tokens.
- All first-party code, identifiers, comments, tests and technical documentation comply with the English-only rule.
- No prohibited inline styling or DOM style assignments are present; approved custom-property updates follow section 9.1.1 and lint checks pass.
- Blade templates contain no inline JavaScript, event handlers or executable framework expressions; frontend lint checks pass.
- Interactive behavior resides in external ES modules with relevant tests and accessible states.
- Relevant unit, feature and integration tests pass.
- Static analysis and formatting pass.
- Errors are logged without leaking secrets.
- The user can understand the module's current state and limitations.

---

## 19. Final architectural direction

The most important architectural decision is not a particular PHP package or folder structure. It is the separation of responsibilities:

- **Laravel handles the application framework concerns.**
- **Modules own coherent capabilities and their business rules.**
- **Application actions coordinate use cases.**
- **Integrations translate external systems into internal data.**
- **The data platform preserves and organizes information.**
- **The visualization layer makes information explorable.**
- **Blade renders markup; external JavaScript modules own browser behavior.**
- **SCSS design tokens keep the interface consistent.**

Build the foundation carefully, then let the actual modules shape the platform.

Nexus should be designed to accommodate future possibilities, but it should only implement abstractions that have a clear purpose today.

---

## 20. Official references

Use official documentation as the source of truth when implementing or upgrading. Versions and recommendations can change.

### PHP

- PHP releases: https://www.php.net/releases/
- Supported PHP branches: https://www.php.net/supported-versions.php
- PHP migration guides: https://www.php.net/manual/en/appendices.php

### Laravel

- Laravel 13 documentation: https://laravel.com/docs/13.x
- Laravel directory structure: https://laravel.com/docs/13.x/structure
- Laravel deployment: https://laravel.com/docs/13.x/deployment
- Laravel release notes: https://laravel.com/docs/13.x/releases

### PHP-FIG

- PER Coding Style: https://www.php-fig.org/per/coding-style/
- PSR-4 Autoloading: https://www.php-fig.org/psr/psr-4/
- PSR-3 Logger Interface: https://www.php-fig.org/psr/psr-3/
- PSR-14 Event Dispatcher: https://www.php-fig.org/psr/psr-14/

### Sass

- Sass documentation: https://sass-lang.com/documentation/
- Sass `@use`: https://sass-lang.com/documentation/at-rules/use/
- Sass `@forward`: https://sass-lang.com/documentation/at-rules/forward/

### Other tools

- PostgreSQL: https://www.postgresql.org/docs/
- Redis: https://redis.io/docs/
- Vite: https://vite.dev/guide/
- PHPStan: https://phpstan.org/user-guide/getting-started
- Laravel Pint: https://laravel.com/docs/13.x/pint
- Pest: https://pestphp.com/docs/installation
- Apache ECharts: https://echarts.apache.org/en/index.html

---

## Appendix A — Example module structure

A possible Smart Home module after it has grown beyond its first vertical slice:

```text
app/Modules/SmartHome/
├── Contracts/
├── routes/
├── resources/views/
├── resources/js/          # Module-specific behavior, when needed
├── resources/scss/        # Module-specific styling, when needed
├── database/migrations/
├── Application/
│   ├── Actions/
│   │   ├── RegisterDevice.php
│   │   └── ImportMeasurements.php
│   ├── Queries/
│   │   ├── GetDeviceOverview.php
│   │   └── GetMeasurementHistory.php
│   ├── DTOs/
│   └── Jobs/
│
├── Domain/
│   ├── Ports/
│   ├── Events/
│   ├── Exceptions/
│   ├── Entities/
│   ├── Services/
│   └── ValueObjects/
│
├── Infrastructure/
│   ├── Persistence/
│   │   └── Models/
│   ├── Providers/
│   └── Mappers/
│
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
│
├── Providers/
│   └── SmartHomeServiceProvider.php
│
└── Tests/
    ├── Unit/
    ├── Feature/
    └── Integration/
```

This is a possible organization, not a requirement to create every directory immediately.

## Appendix B — Example SCSS entry point

```scss
// resources/scss/app.scss

@use "abstracts";
@use "base/reset";
@use "base/typography";
@use "base/global";

@use "layout/app-shell";
@use "layout/sidebar";
@use "layout/topbar";

@use "components/buttons";
@use "components/cards";
@use "components/forms";
@use "components/tables";
@use "components/charts";

@use "themes/light";

// Add only when the owning module and stylesheet exist:
@use "../../app/Modules/SmartHome/resources/scss/index";
```

Keep the entry point explicit. Add each stylesheet when it exists and is needed; omit the example module import until its file exists.

## Appendix C — Example application action and DTO

```php
<?php

declare(strict_types=1);

namespace App\Modules\SmartHome\Application\DTOs;

final readonly class MeasurementData
{
    public function __construct(
        public string $entityId,
        public float $value,
        public string $unit,
        public \DateTimeImmutable $occurredAt,
        public ?string $sourceRecordId = null,
    ) {
    }
}
```

```php
<?php

declare(strict_types=1);

namespace App\Modules\SmartHome\Application\Actions;

use App\Modules\SmartHome\Application\DTOs\MeasurementData;
use App\Modules\SmartHome\Domain\Ports\MeasurementWriter;

final readonly class ImportMeasurements
{
    public function __construct(
        private MeasurementWriter $writer,
    ) {
    }

    /**
     * @param list<MeasurementData> $measurements
     */
    public function handle(array $measurements): int
    {
        return $this->writer->storeMany($measurements);
    }
}
```

The DTO represents validated internal data. Provider-specific JSON parsing should happen in the integration adapter before this action is called.
