# ADR 0003 — SCSS with central design tokens (no Tailwind)

**Date:** 2026-12-15
**Status:** Accepted

## Context

Nexus needs a consistent, themeable visual design. The styling approach must support dark/light themes, component scoping, and must not require inline styles or utility-class-heavy markup.

## Decision

Use **Dart Sass** with the `@use` / `@forward` module system. Define a two-layer token system: palette tokens (raw values) and semantic CSS custom properties (meaning-based). No Tailwind CSS or other utility-first framework.

## Alternatives considered

**Tailwind CSS:** Ships in the default Laravel scaffold. Rejected because it encourages utility classes in markup, makes theming with CSS custom properties harder, and conflicts with the architecture's no-inline-styling rule (utility classes are semantically equivalent to inline styles for this purpose).

**Plain CSS:** No pre-processing. Rejected because Sass modules provide useful tooling (variables, mixins, functions) while keeping the design token system manageable.

## Consequences

- Design tokens are centralized: changing a semantic color updates the whole UI.
- Light/dark themes work by overriding semantic CSS custom properties.
- Module styles import from the central abstracts entry point, ensuring consistent tokens without global namespace pollution.
- No utility classes in markup — styles live in SCSS component files.
- Build validation for SCSS runs in CI.
