# VAPT Report — Target: <peer group name / staging URL>
Tester group: Clinic Appointment Management System team
Testing window: <date/time> | Scope: assigned target only | Non-destructive testing only

## Summary
| ID | Finding | Severity | Endpoint |
|---|---|---|---|
| F-01 | | | |

## Test coverage (document even if no exploit was found)
| Area | Test cases performed | Result |
|---|---|---|
| Authentication | weak password, brute-force/rate limit (small count), session cookie flags | |
| Access control | IDOR on record IDs, admin routes as normal user, mass assignment (`role`) | |
| Injection | SQLi in search/filter (benign payloads), reflected/stored XSS | |
| File upload | wrong MIME, double extension, oversize, direct URL access | |
| Config | APP_DEBUG error page, `/.env`, `/storage` exposure, security headers | |

## Finding template
**F-01 — Title** · Severity: Low/Medium/High/Critical · Endpoint: `METHOD /path`
- **Steps to reproduce:** 1) … 2) … 3) …
- **Proof of Concept:** screenshot / HTTP request-response (benign, non-destructive)
- **Impact:**
- **Remediation (Laravel):** e.g. `Gate::authorize('view', $record);`
