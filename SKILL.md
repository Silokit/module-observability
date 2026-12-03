---
name: silokit-module-observability
description: Use when an app needs: Logs, metrics, traces and health, with redaction. Not yet built (skeleton).
---

1. Reach this module only through Core: `$kit->extension('observability')`. Never import its classes.
2. It is a skeleton. Don't call anything beyond the Registry entry until its contracts exist.
3. It does not own: Audit (Core).
