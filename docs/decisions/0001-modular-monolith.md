# ADR 0001 — Modular monolith architecture

**Date:** 2026-12-15
**Status:** Accepted

## Context

Nexus is a personal data platform built by one developer. It needs to support multiple data domains (smart home, music, fitness, etc.), integrations with external services, and a visualization layer. The architecture must allow growth without requiring a redesign from scratch.

## Decision

Build Nexus as a **modular monolith**: a single deployable Laravel application with explicit module boundaries, enforced through Pest architecture tests and namespace conventions.

## Alternatives considered

**Microservices:** Each domain as a separate service. Rejected because the operational complexity (service discovery, distributed transactions, independent deployments) is not justified for a single-developer personal application.

**Flat monolith:** A single application with no enforced boundaries. Rejected because it leads to the same problems observed in prior projects: large controllers, implicit dependencies, and difficulty understanding what owns what.

## Consequences

- Clear ownership: each module owns its domain, persistence, and routes.
- Architecture tests enforce boundaries at every CI run.
- No distributed systems complexity.
- If a domain ever needs to become a separate service, the module boundary makes the extraction path clearer.
- Requires discipline not to bypass module boundaries even when it is convenient.
