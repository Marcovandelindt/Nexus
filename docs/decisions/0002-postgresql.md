# ADR 0002 — PostgreSQL as primary database

**Date:** 2026-12-15
**Status:** Accepted

## Context

Nexus collects time-series measurements, relational domain data, and semi-structured provider payloads. The database must support complex queries, good indexing, JSONB for payload storage, and a path to time-series optimization if needed.

## Decision

Use **PostgreSQL** as the primary database. No separate time-series database at this stage.

## Alternatives considered

**MySQL / MariaDB:** Familiar but weaker JSONB support, less flexible indexing, and no native path to TimescaleDB.

**SQLite:** Suitable for development only. Lacks the query and type capabilities needed for the analytical use cases Nexus will have.

**InfluxDB / TimescaleDB from day one:** Premature. Start with PostgreSQL tables and evaluate time-series extensions when actual measurement volume or query performance requires it.

## Consequences

- Strong relational integrity, JSONB when useful, and good analytical query support.
- Tests run against a real PostgreSQL instance (nexus_test database in DDEV).
- TimescaleDB can be added later as a PostgreSQL extension without replacing the database.
- Requires running PostgreSQL in the local development environment (provided by DDEV).
