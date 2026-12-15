# Defense & Patch Log — Clinic Appointment Management System
ITM 112 — Information Assurance and Security 2 (Finals)

## A. Defenses implemented (Blue Team)
| Control | Where |
|---|---|
| Strong passwords (min 12, mixed case, number, symbol) | `AppServiceProvider` + `AuthController` |
| RBAC (admin / patient) | `EnsureAdmin` middleware, `routes/web.php` |
| IDOR / ownership checks | `AppointmentPolicy`, `AppointmentController`, `AttachmentController` |
| Mass-assignment protection (`role`, `user_id`, `status` not fillable) | `User`, `Appointment` models |
| Validation + parameterized queries (SQLi) | `AppointmentRequest`, Eloquent query builder |
| Escaped output (XSS) | Blade `{{ }}` only, no `{!! !!}` |
| Upload security (MIME, size, random name, private storage, forced download) | `AppointmentRequest`, `AttachmentService`, `AttachmentController` |
| CSRF tokens | `@csrf` on every form |
| Login rate limiting (5/min per email+IP) | `AuthController` |
| Session regeneration on login/logout | `AuthController` |
| `APP_DEBUG=false` | `.env.example` / Render env |
| Security headers + CSP | `SecurityHeaders` middleware |
| Security logging | `LogSuspiciousRequests`, `storage/logs/security.log` |

## B. Attacks detected in logs (fill in after the testing window)
| # | Date/Time | Source IP | Log message | Payload | Attack type |
|---|---|---|---|---|---|
| 1 | | | | | |

> Paste the relevant lines from `storage/logs/security.log` (on Render: Shell / Logs tab).

## C. Vulnerabilities reported by the Red Team and patches applied
| # | Finding | Severity | Affected endpoint | Code patch (file + change) | Commit |
|---|---|---|---|---|---|
| 1 | | | | | |
