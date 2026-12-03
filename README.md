# silokit/module-observability: Observability

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `observability` (`$kit->extension('observability')`) |
| **Composer** | `silokit/module-observability` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 4 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-observability`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.7; this module approved by the BDFL on 3 Dec 2026 ([D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37)) |

## 1. Purpose

Provide common logs, metrics, traces and health contracts for every module, with redaction so that secrets and private content never reach telemetry.

## 2. What this module must achieve

- Structured logs
- Metrics
- Traces
- Health and readiness
- Correlation and trace identifiers
- Alert routing integration
- Retention and access controls
- Operational dashboards and evidence

## 3. Scope and ownership

Telemetry contracts, redaction rules and alert routing.

## 4. Non-responsibilities

- Audit, which stays with Core and is append-only and tamper-evident

## 5. Consumers

Every module; `module-deploy` (health checks), `module-security`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('observability')`), and `silokit module install observability` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- Telemetry backend adapters

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `observability.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `ObservabilityExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Consumes health signals; raises operational alerts through `module-communications`. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Credentials, tokens and private content are redacted before emission. Telemetry is never a substitute for audit.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Telemetry lives in the backend; this module keeps only configuration. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Redaction catches secrets in logs and traces; correlation ids flow end to end.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/Observability/ObservabilityExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.7.
2. Define the log, metric and trace contracts
3. Port `X-Request-Id` and correlation ids from Core
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- First telemetry backend
- Every interface below is proposed until it is approved in `Silokit/contracts`.
