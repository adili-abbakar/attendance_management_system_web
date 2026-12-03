# UniAttend — Laravel Application Audit Report

**Audit type:** Inspection-only (no source, schema, dependency, or Git changes made).
**Repository:** `/home/adili-abbakar/Projects/attendance_management_system_web`
**Date:** 2026-12-02
**Branch audited:** `develop`

> Secrets (APP_KEY, DB_PASSWORD, MAIL_PASSWORD, AWS keys, etc.) were **not** read or reproduced. Only environment variable **names** are referenced.

---

## 1. Repository and environment inventory

| Item | Finding | Evidence |
|---|---|---|
| Git root | `/home/adili-abbakar/Projects/attendance_management_system_web` | `git rev-parse --show-toplevel` |
| Branch | `develop` | `git branch --show-current` |
| Working tree | No changes reported at audit time | `git status --short` |
| PHP (CLI) | 8.5.13 | `php -v` |
| Laravel | 13.44.1 | `php artisan --version` |
| Composer constraint | `php: ^8.3`, `laravel/framework: ^13.17`, `laravel/sanctum: ^4.0` | `composer.json:12-15` |
| `composer validate` | valid | `composer validate --no-check-publish` |
| Node.js / npm | **Not installed / not on PATH** (`node: command not found`) | `node -v` |
| Frontend build | Vite 8 + Tailwind 4 configured, but **not runnable** (no Node) | `package.json`, `vite.config.js` |
| Active DB | **MySQL** (`uniattend`), not the sqlite file | Laravel `DB` connection error showed `Connection: mysql` |
| `.env` tracked? | No (good) | `git ls-files --error-unmatch .env` → not tracked |
| `.env.example` | Present | `ls .env.example` |
| Docs | `README.md` (default Laravel), `CLAUDE.md` (Boost guidelines), `AGENTS.md` | file heads |

**Documentation note:** `CLAUDE.md` states "PHP 8.4" while the runtime is 8.5.13 — minor inconsistency (Low).

---

## 2. Existing architecture and folder structure

Actual `app/` tree (complete):

```
app/Enums/{AccountStatus,SyncOperationType,UserRole}.php      (all EMPTY)
app/Exceptions/{BusinessRuleException,SynchronizationException}.php (all EMPTY)
app/Http/Controllers/Controller.php
app/Http/Controllers/Auth/{ForgotPassword,LockScreen,Login,Main,Register,ResetPassword,TwoFactorAuth}Controller.php
app/Http/Controllers/Web/Dashboard/DashboardController.php
app/Models/{AcademicSession,Actions,AttendanceRecord,Course,Device,InstitutionMembership,Lecturer,LectureSession,Level,Student,SyncChange,SyncCheckpoint,User}.php
app/Policies/{Attendance,Course,Institution,Student}Policy.php (all EMPTY)
app/Providers/AppServiceProvider.php                          (empty register/boot)
app/View/Components/layout.footer.php
```

- **No** `Services/`, `Repositories/`, `Jobs/`, `Events/`, `Listeners/`, `Notifications/`, `FormRequests/`, or custom `Middleware/` directories exist.
- Controllers are extremely thin (most only `return view(...)`).
- `routes/api/v1.php` is **empty**; `routes/api.php` only exposes `/api/user` behind `auth:sanctum`.
- `bootstrap/app.php` registers **no** middleware aliases (no `role`/`permission`/`throttle` customization) and only configures JSON rendering for `api/*`.

**Assessment:** Separation of concerns is *structurally* reasonable (thin controllers, models, policies, enums), but almost the entire domain layer is unimplemented scaffolding.

---

## 3. Naming and coding conventions audit

| Finding | Severity | Location | Notes |
|---|---|---|---|
| Class component `layout.footer` is lowercase (PSR-4/class-name violation) and duplicates the anonymous `x-layout.footer` component | Low | `app/View/Components/layout.footer.php:9` | Two mechanisms for the same footer; class is unused. |
| `MainController` is an empty stub | Low | `app/Http/Controllers/Auth/MainController.php` | Dead file. |
| Model `Actions` is ambiguous and plural (Eloquent models are singular) | Low | `app/Models/Actions.php` | Likely intended `Action`/`ActivityLog`. |
| Route file `routes/web/public.php` only holds the root redirect | Low | `routes/web/public.php` | Naming implies more than it contains. |
| Enums/Exceptions/Policies are empty files (0 bytes) | High | `app/Enums/*`, `app/Exceptions/*`, `app/Policies/*` | Not referenced anywhere (no fatal today) but broken scaffolding. |
| No `pint.json`; Pint runs on defaults | Low | repo root | Acceptable, but no project-standard pinning. |

Genuine inconsistencies only; no cosmetic churn recommended.

---

## 4. Database architecture audit

**Verified DB state (MySQL `uniattend`): 10 tables, all Laravel defaults:**
`cache, cache_locks, failed_jobs, job_batches, jobs, migrations, password_reset_tokens, personal_access_tokens, sessions, users`.

**Migrations present (4):**
- `0001_01_01_000000_create_users_table.php` (users, password_reset_tokens, sessions)
- `0001_01_01_000001_create_cache_table.php`
- `0001_01_01_000002_create_jobs_table.php`
- `2026_11_30_144535_create_personal_access_tokens_table.php`

**`users` table columns:** `id, name, email(unique), email_verified_at, password, remember_token, timestamps`. **No** `role`, `status`, `institution_id`, or membership columns.

| Finding | Severity | Evidence | Consequence |
|---|---|---|---|
| **No domain schema at all** — institutions, students, lecturers, courses, academic_sessions, levels, course_enrolments, lecture_sessions, attendance_records, participation, devices, sync tables are all missing | **Critical** | `database/migrations/*` (only 4 default migrations); MySQL `SHOW TABLES` | Every domain model (`Student`, `Course`, `AttendanceRecord`, `Device`, `SyncChange`, `SyncCheckpoint`, etc.) points at non-existent tables; any query fatals. |
| All 12 domain models are empty stubs (`//`) — no `$fillable`, casts, or relationships | **Critical** | `app/Models/{Student,Lecturer,Course,AttendanceRecord,LectureSession,Device,SyncChange,SyncCheckpoint,AcademicSession,Actions,InstitutionMembership,Level}.php` | No relations, no mass-assignment config, no institution isolation. |
| No foreign keys, unique constraints, indexes, soft deletes, or timestamps defined for domain data | High | (no migrations) | Data integrity and rollback behavior undefined. |
| `database/database.sqlite` is vestigial (app uses MySQL) | Low | `database/database.sqlite` present; connection is mysql | Confusing artifact. |

**Comparison to agreed architecture:** The institution/role/membership/attendance/sync model is **not implemented** in the database. Do not modify migrations during this audit.

---

## 5. Authentication and authorization audit

| Finding | Severity | Location | Detail |
|---|---|---|---|
| Sanctum installed but **`User` does not use `HasApiTokens`** | **Critical** | `app/Models/User.php:13-18` | `createToken()`/`tokens()` unavailable → no API token issuance/revocation; Flutter cannot authenticate. |
| `api/v1.php` empty; only `/api/user` exists | High | `routes/api/v1.php`, `routes/api.php:6-8` | No login/refresh/logout endpoints for a mobile client. |
| **Login redirect loop** | **Critical** | `LoginController.php:31` → `routes/web/public.php:6` (`dashboard` = `/`) → `DashboardController.php:12` (redirects to `login`) | `attemptLogin` redirects to `route('dashboard')` = `/`, which redirects back to `login`; the `guest` middleware then redirects authenticated users to `dashboard` (`/`) again → loop. |
| No authorization/role enforcement; admin & super-admin routes only use `auth,verified` | **Critical** | `routes/web/admin.php:5`, `routes/web/super-admin.php:5` | Any authenticated user can access `/admin/*` and `/super-admin/*`. No institution isolation. |
| Policies empty | High | `app/Policies/*Policy.php` | No `authorize()`/gate checks possible. |
| No rate limiting on login or API | High | `routes/web/auth.php`, `bootstrap/app.php:15-17` | Brute-force / credential-stuffing exposure. |
| Public registration route + view present | High | `routes/web/auth.php:16-17`, `RegisterController.php` | Contradicts "no public lecturer self-registration". `POST register` maps to `register()` which only re-renders the form (no `attemptRegister`). |
| Login validation uses non-existent `password` rule; no remember-me; no verification gate | Medium | `LoginController.php:22-25` | `'password' => 'required|password'` — `password` is not a validation rule. `remember` checkbox ignored. |
| No password reset delivery (forgot/reset only render views) | High | `ForgotPasswordController.php`, `ResetPasswordController.php` | Feature is non-functional. |
| 2FA only renders a view; no TOTP enrollment/verification | High | `TwoFactorAuthController.php` | Security feature is UI-only. |
| `verified` middleware used but `User` does not implement `MustVerifyEmail` | Low | `routes/web/admin.php:5`, `User.php` | Currently passes (non-MustVerifyEmail users bypass), but intent is ambiguous. |

**Institution admin creating lecturer accounts without public self-registration:** **Not supported** — no provisioning logic, no role model, and a public register route exists.

---

## 6. REST API audit

| Finding | Severity | Evidence |
|---|---|---|
| No `/api/v1` endpoints | **Critical** | `routes/api/v1.php` empty |
| Only `/api/user` (sanctum) | High | `routes/api.php:6-8` |
| No API controllers, resources, pagination, filtering, sorting, rate limiting, or docs | High | (no `Http/Controllers/Api`, no `Http/Resources`) |
| JSON error rendering configured for `api/*` | Low (positive) | `bootstrap/app.php:19-21` |

**Flutter integration verdict:** The current API **cannot** support the Flutter app without major architectural additions (token auth, domain endpoints, sync endpoints). No new endpoints were added during this audit.

---

## 7. Synchronization readiness audit

| Capability | Status | Evidence |
|---|---|---|
| Device registration / identifiers | **Missing** (model stub only) | `app/Models/Device.php` empty; no devices table |
| Outbox / change tracking | **Missing** (stub only) | `app/Models/SyncChange.php` empty; no table |
| Checkpoints | **Missing** (stub only) | `app/Models/SyncCheckpoint.php` empty; no table |
| Push/pull endpoints | **Missing** | `routes/api/v1.php` empty |
| Idempotency / conflict handling / tombstones | **Missing** | no code |
| Server-generated IDs / timestamp conventions / transactions | **Missing** | no code |
| Enums `SyncOperationType` | **Empty file** | `app/Enums/SyncOperationType.php` |

**Conclusion:** Synchronization is **planned only**; nothing is implemented. No sync code was added.

---

## 8. Frontend and Metis integration audit

| Finding | Severity | Evidence |
|---|---|---|
| UniAttend frontend uses static assets under `public/uniattend/` (compiled Metis CSS, Bootstrap module, vanilla JS); no Alpine | Low (respected decision) | `resources/views/layouts/base.blade.php`, `public/uniattend/*` |
| Vite pipeline (`resources/js/app.js` = `//`, `resources/css/app.css`) is effectively unused by the UniAttend pages | Low | `resources/js/app.js`, `package.json` |
| Node/npm absent → `npm run build`/`vite` cannot run in this environment | Medium (tooling gap) | `node -v` fails |
| Blade layouts/components are role-aware and render (39/39 views compiled at build time) | Low (positive) | `resources/views/layouts/*`, `components/*` |
| No Alpine.js remains in UniAttend views | Low (positive) | grep for `x-data`/`x-*` → none |

No frontend redesign performed or recommended during this audit.

---

## 9. Security and reliability findings

| # | Finding | Severity | Location | Consequence / Correction |
|---|---|---|---|---|
| S1 | No authorization on admin/super-admin routes | **Critical** | `routes/web/admin.php`, `super-admin.php` | Any authenticated user reaches privileged pages. Add role/institution middleware + policies (later stage). |
| S2 | No rate limiting on login/API | High | `routes/web/auth.php`, `bootstrap/app.php` | Brute force. Add `throttle` (later). |
| S3 | Sanctum token auth unusable (no `HasApiTokens`) | **Critical** | `User.php` | No API security. Add trait + token endpoints (later). |
| S4 | Login redirect loop | **Critical** | `LoginController.php:31`, `DashboardController.php:12` | Broken auth UX. Fix redirect target (later). |
| S5 | Session cookie not forced Secure | Medium | `config/session.php:172` (`SESSION_SECURE_COOKIE` null) | Set secure in production. |
| S6 | Inline validation only; no Form Requests | Medium | controllers | Centralize validation (later). |
| S7 | Public registration present | High | `routes/web/auth.php:16-17` | Remove/guard (later). |
| S8 | Password reset / 2FA non-functional | High | auth controllers | Implement (later). |
| S9 | No mass-assignment protection config (models empty) | Medium | `app/Models/*` | Add `$fillable` when models are built. |
| S10 | No transactions/domain logic yet | Low | — | N/A until domain built. |

**Positives:** CSRF via `ValidateCsrfToken` (web), `http_only` sessions, `same_site=lax`, hashed password cast, `.env` untracked, JSON rendering for API, no secrets in repo.

---

## 10. Dependencies and testing results

**Commands run (non-destructive) and outcomes:**

| Command | Outcome |
|---|---|
| `composer validate --no-check-publish` | `./composer.json is valid` |
| `php artisan --version` | `Laravel Framework 13.44.1` |
| `php artisan route:list` | 50 routes listed (web + empty api + default) |
| `php artisan test` | **FAILED** — 2 tests, 1 passed, 1 failed (`Feature\ExampleTest` expected 200, got 302) |
| `node -v` / `npm -v` | not found (frontend build not runnable) |

**Test coverage:** Only default Pest examples (`tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php`). **No domain/auth/API tests.** The default feature test fails because `/` now redirects (302) to login.

**Dependencies:** `laravel/framework ^13.17`, `laravel/sanctum ^4.0`, `laravel/tinker ^3.0`; dev: Pest 5, Pint, Boost, Collision, Faker. No frontend runtime deps (Vite/Tailwind only).

---

## 11. Cross-application compatibility observations (Flutter)

- **Authentication:** Flutter cannot obtain tokens — `User` lacks `HasApiTokens`; no `/api/v1` login/refresh/logout. **Blocking.**
- **Domain data:** No institutions/students/courses/attendance endpoints or tables. **Blocking.**
- **Offline sync:** No device registration, outbox, checkpoints, push/pull, idempotency, or tombstones. **Blocking.**
- **Data model parity:** The Flutter app's expected entities have no server-side schema to map to. **Blocking.**
- **Conclusion:** Integration would require major backend additions; the current API is not a viable base for the Flutter client without the corrections in §12.

---

## 12. Recommended corrections and priorities

> None of these were implemented. Timing is advisory for the roadmap.

### Critical (do first, in a dedicated backend stage)
1. **Add domain migrations & schema** (institutions, memberships, users role/status, students, lecturers, courses, academic_sessions, levels, course_enrolments, lecture_sessions, attendance_records, participation, devices, sync tables) with FKs, uniques, indexes, timestamps, soft deletes. *(Affects all `app/Models/*`.)*
2. **Implement `User` for API + roles**: add `HasApiTokens`, `role`/`status`/`institution` fields, relationships. *(Affects `User.php`, migrations, Sanctum.)*
3. **Fix login redirect loop**: make `attemptLogin` redirect to a real post-login landing (e.g., role-based dashboard), and stop `DashboardController` from bouncing authenticated users back to `login`. *(LoginController, DashboardController, routes/web/public.php.)*
4. **Add authorization**: role/institution middleware + real Policies; protect `/admin/*` and `/super-admin/*`. *(routes, `app/Policies/*`, new middleware.)*
5. **Build `/api/v1`**: token login/logout/refresh + domain endpoints with consistent JSON, pagination, filtering, rate limiting. *(new `Http/Controllers/Api`, `Http/Resources`, `routes/api/v1.php`.)*

### High
6. Remove/guard public registration; implement lecturer provisioning by institution admins.
7. Add rate limiting (`throttle`) to login and API.
8. Implement password reset delivery and real 2FA (TOTP) or remove the UI.
9. Fix login validation (`password` rule → `string`), honor `remember`, enforce verification.
10. Add domain tests; fix the failing default `ExampleTest`.

### Medium
11. Force `SESSION_SECURE_COOKIE` in production; review cookie config.
12. Introduce Form Requests for validation.
13. Implement sync primitives (device registry, outbox/change feed, checkpoints, push/pull, idempotency, tombstones) — separate sync stage.
14. Resolve empty enums/exceptions (implement or delete) and empty policies.

### Low
15. Remove vestigial `database/database.sqlite`; reconcile `CLAUDE.md` PHP version; add `pint.json` if desired; clean `MainController`, `Actions` model name, duplicate footer component; document the project in `README.md`.
16. Install Node/npm to make the Vite build reproducible (or document that UniAttend uses static assets).

---

## Summary

The Laravel application is an early scaffold: **the entire domain (institutions, users/roles, students, lecturers, courses, attendance, devices, sync) is unimplemented** — models, enums, policies, and exceptions are empty, and only Laravel's default tables exist. Authentication is session-only with a **login redirect loop**, **no authorization**, **no rate limiting**, and **Sanctum is non-functional** (no `HasApiTokens`, empty `api/v1`). The test suite fails. The frontend (Metis-based, vanilla JS) is in better shape and was left untouched.

**No corrections were applied. Awaiting approval before proposing/implementing fixes.**