# UniAttend — Laravel Remediation Plan

**Basis:** `LARAVEL_AUDIT_REPORT.md` (verified against source, not accepted blindly).
**Type:** Planning-only. No source, schema, dependency, route, auth, frontend, or Git changes made.
**Repository:** `/home/adili-abbakar/Projects/attendance_management_system_web` · branch `develop`.

---

## 1. Verification of key audit findings

| Finding | Re-verified? | Evidence |
|---|---|---|
| Missing domain schema | **Confirmed** | Only 4 default migrations; MySQL `uniattend` has 10 default tables; all 12 domain models are empty stubs. |
| Empty domain models | **Confirmed** | `app/Models/{Student,Course,AttendanceRecord,Device,SyncChange,SyncCheckpoint,...}.php` contain only `//`. |
| Sanctum non-functional | **Confirmed** | `app/Models/User.php:18` uses only `HasFactory, Notifiable` (no `HasApiTokens`); `routes/api/v1.php` empty. |
| Login redirect loop | **Confirmed** | `LoginController.php:31` → `route('dashboard')`; `routes/web/public.php:7` names `/` `dashboard`; `DashboardController.php:12` → `route('login')`; vendor `RedirectIfAuthenticated::defaultRedirectUri()` returns `route('dashboard')` for authenticated users. Loop: `/` ⇄ `/auth/login`. |
| Missing authorization / isolation | **Confirmed** | `routes/web/admin.php:5`, `super-admin.php:5` use only `auth,verified`; `app/Policies/*` empty; no role/institution columns. |
| Public registration | **Confirmed** | `routes/web/auth.php:16-17`; `RegisterController` has no `attemptRegister` (POST re-renders). |
| Password reset / 2FA | **Confirmed** | `ForgotPasswordController`, `ResetPasswordController`, `TwoFactorAuthController` only `return view(...)`. |
| API organization | **Confirmed** | `routes/api.php` only `/api/user`; `api/v1.php` empty; no API controllers/resources. |
| Validation / rate limiting | **Confirmed** | `LoginController.php:24` uses invalid `password` rule; no `throttle` anywhere. |
| Tests / failures | **Confirmed** | `php artisan test` → 1 failed (default `ExampleTest` 302≠200); no domain tests. |
| Frontend / deps | **Confirmed** | Node/npm absent; Vite configured but unused by UniAttend static assets; no Alpine in views. |

No audit conclusion required revision.

---

## 2. Classification of findings

### A. Immediate defects (correct first — small, isolated, low rework risk)
- A1 Login redirect loop (Critical).
- A2 Invalid login validation rule + ignored `remember` (High).
- A3 No rate limiting on login (High).
- A4 Public registration route contradicts requirements (High).
- A5 Failing default test + no domain tests (High).
- A6 Session cookie not forced Secure in production (Medium).

### B. Foundational architecture (design before coding)
- B1 Domain database schema (Critical).
- B2 User/role/institution-membership model + Sanctum token model (Critical).
- B3 Authorization model (policies/middleware, institution isolation) (Critical).
- B4 API response/error conventions + versioning (High).
- B5 Synchronization foundations (device/outbox/checkpoint/idempotency) (High, later).

### C. Later roadmap features
- C1 Institution administration module.
- C2 Academic management (sessions, faculties, departments, levels).
- C3 Lecturer/student/course management + enrolments.
- C4 Attendance & participation.
- C5 `/api/v1` domain endpoints for Flutter.
- C6 Offline synchronization (push/pull/conflict/tombstones).
- C7 Password reset delivery + real TOTP 2FA.
- C8 Production hardening (logging, monitoring, backups).

### D. Low-priority cleanup
- D1 Remove vestigial `database/database.sqlite`.
- D2 Reconcile `CLAUDE.md` PHP version (8.4 → 8.5).
- D3 Rename/remove `MainController`, `Actions` model, duplicate `layout.footer` class component.
- D4 Add `pint.json`; expand `README.md`.
- D5 Install/document Node for Vite reproducibility.

**Sequencing principle:** A → B → C (in dependency order) → D. Do not start C before B is stable.

---

## 3. Database architecture plan (design only — no migrations written)

Legend: **PK** primary key, **FK** foreign key, **UQ** unique, **IX** index, **SD** soft delete, **TS** timestamps. All tables carry `id` (PK, bigint), `TS`, and `SD` unless noted. Institution-owned tables carry `institution_id` (FK→institutions) with **composite ownership indexes**.

### 3.1 institutions
- Purpose: tenant root; all academic data hangs off it.
- Columns: `name`, `slug` (UQ), `type` (enum: university/polytechnic/college), `email`, `phone`, `address`, `status` (enum active/pending/suspended), `branding` (json/logo path), `settings` (json).
- Keys: PK `id`; UQ `slug`; IX `status`.
- Relationships: hasMany users(memberships), students, lecturers, courses, academic_sessions, levels, devices.
- SD: yes. TS: yes.

### 3.2 users (extend existing)
- Add: `status` (enum active/inactive/suspended), `email_verified_at` (exists), `password` (exists), `remember_token` (exists). No `role` column (roles via membership/roles).
- Relationships: belongsToMany institutions via `institution_user` (membership); hasMany tokens (Sanctum).
- UQ: `email` (exists). IX: `status`.
- SD: no (use status). TS: yes.

### 3.3 roles & permissions (authorization)
- `roles`: `name`, `slug` (UQ), `scope` (platform/institution), `description`. UQ `slug`.
- `permissions`: `name`, `slug` (UQ), `description`. UQ `slug`.
- `permission_role` (pivot): `role_id`, `permission_id` (UQ composite).
- `role_user` (pivot): `role_id`, `user_id`, `institution_id` (nullable for platform roles) (UQ role+user+institution).
- Purpose: RBAC with institution scoping. Avoids a boolean `is_admin` column.
- Note: institution membership (3.4) can be merged with `role_user` if a single membership table is preferred — see Unresolved Q1.

### 3.4 institution_user (membership) — *or merged into role_user*
- Purpose: a user's membership + base role in an institution.
- Columns: `institution_id` (FK), `user_id` (FK), `role_id` (FK), `status` (active/invited/suspended).
- UQ: (`institution_id`,`user_id`). IX: `user_id`.
- SD: yes.

### 3.5 lecturers
- Purpose: teaching staff profile (domain entity, distinct from `users` account).
- Columns: `institution_id` (FK), `user_id` (FK, nullable until account provisioned), `staff_number` (UQ per institution), `first_name`, `last_name`, `email`, `phone`, `department_id` (FK, nullable), `status`.
- UQ: (`institution_id`,`staff_number`). IX: `institution_id`,`department_id`.
- Relationships: belongsTo institution, user, department; hasMany courses (assigned), lecture_sessions.
- SD: yes. TS: yes.

### 3.6 students
- Columns: `institution_id` (FK), `student_number` (UQ per institution), `first_name`, `last_name`, `email`, `phone`, `department_id` (FK), `level_id` (FK), `status`.
- UQ: (`institution_id`,`student_number`). IX: `institution_id`,`department_id`,`level_id`.
- Relationships: belongsTo institution, department, level; belongsToMany courses via `course_student` (enrolments).
- SD: yes. TS: yes.

### 3.7 academic_sessions
- Columns: `institution_id` (FK), `name` (e.g. "2025/2026"), `start_date`, `end_date`, `is_active`, `status`.
- UQ: (`institution_id`,`name`). IX: `institution_id`,`status`.
- Relationships: hasMany courses, lecture_sessions.
- SD: yes. TS: yes.

### 3.8 levels
- Columns: `institution_id` (FK), `name` (e.g. "100 Level"), `ordering` (int), `status`.
- UQ: (`institution_id`,`name`). IX: `institution_id`,`ordering`.
- SD: yes. TS: yes.

### 3.9 faculties & departments (academic structure)
- `faculties`: `institution_id`, `name`, `status`. UQ (`institution_id`,`name`).
- `departments`: `institution_id`, `faculty_id` (FK, nullable), `name`, `status`. UQ (`institution_id`,`name`). IX `faculty_id`.
- Referenced by lecturers/students/courses via `department_id`.

### 3.10 courses
- Columns: `institution_id` (FK), `academic_session_id` (FK), `department_id` (FK), `level_id` (FK), `code`, `title`, `status`.
- UQ: (`institution_id`,`academic_session_id`,`code`). IX: `institution_id`,`department_id`.
- Relationships: belongsTo institution/session/department/level; belongsToMany lecturers via `course_lecturer`; belongsToMany students via `course_student`.
- SD: yes. TS: yes.

### 3.11 course_student (enrolments)
- Columns: `course_id` (FK), `student_id` (FK), `institution_id` (FK, denormalized for isolation), `enrolled_at`.
- UQ: (`course_id`,`student_id`) — duplicate detection. IX: `student_id`,`institution_id`.
- SD: yes (tombstone on unenrol). TS: yes.

### 3.12 course_lecturer (assignment)
- Columns: `course_id` (FK), `lecturer_id` (FK). UQ composite. SD: yes. TS: yes.

### 3.13 lecture_sessions
- Purpose: a scheduled/held class meeting that attendance is recorded against.
- Columns: `institution_id` (FK), `course_id` (FK), `lecturer_id` (FK), `academic_session_id` (FK), `starts_at`, `ends_at`, `status`, `created_by` (FK user), `device_id` (FK, nullable — origin).
- UQ: none (multiple sessions allowed). IX: `institution_id`,`course_id`,`starts_at`.
- Relationships: hasMany attendance_records.
- SD: yes. TS: yes.

### 3.14 attendance_records
- Columns: `institution_id` (FK), `lecture_session_id` (FK), `student_id` (FK), `status` (present/absent/late), `marked_at`, `marked_by` (FK user), `device_id` (FK, nullable), `client_uuid` (UQ for idempotency), `source` (enum web/flutter).
- UQ: (`lecture_session_id`,`student_id`) **and** UQ `client_uuid`. IX: `institution_id`,`student_id`,`status`.
- SD: yes (tombstone). TS: yes.

### 3.15 participation_records (if distinct from attendance)
- Only add if participation is graded/qualitative beyond present/absent. Columns: `institution_id`, `lecture_session_id`, `student_id`, `score`/`note`, `client_uuid` (UQ). UQ (`lecture_session_id`,`student_id`). Otherwise **fold into attendance_records** to avoid an unnecessary table (see Unresolved Q2).

### 3.16 devices
- Columns: `institution_id` (FK), `user_id` (FK, owner/lecturer), `device_uuid` (UQ), `platform`, `app_version`, `last_seen_at`, `status`.
- UQ: `device_uuid`. IX: `institution_id`,`user_id`.
- Relationships: hasMany sync_changes/checkpoints (via device_id).
- SD: no. TS: yes.

### 3.17 sync_changes (outbox/change feed)
- Columns: `institution_id` (FK), `device_id` (FK, nullable for server-origin), `entity_type`, `entity_id`, `client_uuid` (UQ — idempotency key), `operation` (enum create/update/delete), `payload` (json), `server_seq` (bigint, auto-increment per institution), `applied_at`.
- UQ: `client_uuid`. IX: (`institution_id`,`server_seq`) — the pull cursor.
- Purpose: ordered, idempotent change feed; soft-deletes become `delete` tombstones.
- SD: no (append-only). TS: yes.

### 3.18 sync_checkpoints
- Columns: `institution_id` (FK), `device_id` (FK), `last_pulled_seq` (bigint), `last_pushed_at`.
- UQ: (`institution_id`,`device_id`). IX: `device_id`.

**Design notes:** `institution_id` is denormalized onto child tables (attendance, enrolments, changes) to make isolation enforceable at the query layer and to key the change feed. Composite `(institution_id, ...)` indexes prevent cross-tenant scans.

---

## 4. Authentication and authorization plan (design only)

### 4.1 Roles
- **Super Admin (platform):** manages institutions and platform administrators; scope = platform.
- **Institution Admin:** manages one institution (academic structure, staff, students, courses, attendance, reports); scope = institution.
- **Lecturer:** accesses assigned courses, records attendance via Flutter; scope = institution (own data).
- (Optional) **Viewer/Support:** read-only.

### 4.2 Permissions (examples)
`institutions.manage`, `users.manage`, `academics.manage`, `courses.manage`, `enrolments.manage`, `attendance.record`, `attendance.view`, `reports.view`, `settings.manage`. Mapped to roles via `permission_role`; institution-scoped via `role_user.institution_id`.

### 4.3 Authentication flows
- **Website (Laravel web guard):** session login via `attemptLogin`; active users only; role determines landing dashboard. Fix loop by redirecting to a role-specific route (not `/`).
- **Flutter (Sanctum):** `POST /api/v1/auth/login` (email+password) → validates active institution + lecturer role → `createToken()` (needs `HasApiTokens`). Token returned. `POST /api/v1/auth/logout` revokes current token. Optional `refresh`. Token expiration via `SANCTUM_EXPIRATION`.
- **Provisioning:** institution admin creates `users` account for a lecturer (no public self-registration). Only `status=active` + lecturer role may obtain a token.
- **Offline:** Flutter needs internet only for initial login/provisioning and periodic sync; cached data usable offline after provisioning.

### 4.4 Token lifecycle
- Issue on login (name = device). Revoke on logout/password change/deactivation. Expiration configurable. Revoke all on institution suspension.

### 4.5 Institution-level authorization
- Every domain query scoped by `institution_id` from the authenticated membership. Policies (`StudentPolicy`, `CoursePolicy`, `AttendancePolicy`, `InstitutionPolicy`) enforce `user.institution_id == model.institution_id` plus permission checks. Middleware `role:` and `institution` gate routes.

---

## 5. API architecture plan (design only)

### 5.1 Conventions
- Base: `/api/v1`. Auth: `Authorization: Bearer <token>` (Sanctum). JSON request/response. Consistent envelope: success `{"data":...,"meta":...}`; error `{"message":..., "errors":{...}}`. Pagination via `?page=&per_page=` with `meta.current_page/last_page/total`. Filtering/sorting via query params. Validation via Form Requests → 422. Rate limiting `throttle:api`. `Accept: application/json` for API.

### 5.2 Proposed endpoints (none exist yet)
- Auth: `POST /auth/login`, `POST /auth/logout`, `GET /auth/me`.
- Devices: `POST /devices`, `GET /devices/me`.
- Sync: `POST /sync/push`, `GET /sync/pull?cursor=`, `GET /sync/checkpoint`.
- Domain (scoped): `institutions/{id}/...`, `academic-sessions`, `levels`, `departments`, `courses`, `courses/{id}/enrolments`, `lecture-sessions`, `attendance`, `students`, `lecturers`, `reports/...`.

### 5.3 Existing vs proposed
- **Existing:** `GET /api/user` (sanctum) only.
- **Proposed:** everything above.

---

## 6. Synchronization plan (design only)

- **Device registration:** `POST /devices` with `device_uuid`; server tracks `last_seen_at`.
- **Server-generated IDs:** `server_seq` per institution on `sync_changes`; server is source of truth.
- **Push:** client sends batch with `client_uuid` per change → server upserts idempotently (UQ `client_uuid`), appends to `sync_changes`, returns accepted/rejected.
- **Pull:** client sends `cursor` (last `server_seq`) → server returns changes `> cursor` ordered by `server_seq`; client stores checkpoint.
- **Change tracking:** all domain writes append to `sync_changes` inside the same DB transaction.
- **Checkpoints:** `sync_checkpoints.last_pulled_seq` per device.
- **Idempotency:** UQ `client_uuid` on attendance/changes.
- **Conflict handling:** server-wins by default; `updated_at`/version compare; tombstones for deletes.
- **Soft deletion:** `deleted_at` + `delete` change events.
- **Transactions:** write + outbox append atomic (`DB::transaction`).
- **Timestamps:** UTC, ISO-8601; `server_seq` for ordering.

---

## 7. Staged implementation order (dependencies)

1. **Stage 1 — Immediate website defects (A1–A6).** No schema dependency. Unblocks a working website.
2. **Stage 2 — Domain & database architecture (B1).** Migrations + model fillable/casts/relations. Foundation for everything.
3. **Stage 3 — Auth & authorization foundations (B2, B3).** `HasApiTokens`, roles/permissions, policies, middleware, fix login to role-based landing, remove/guard public registration.
4. **Stage 4 — Institution administration (C1).** Institutions + platform admins CRUD (depends on 2,3).
5. **Stage 5 — Academic management (C2).** Sessions, faculties, departments, levels.
6. **Stage 6 — Lecturer/student/course management (C3).** + enrolments (depends on 5).
7. **Stage 7 — API foundations (B4, C5).** `/api/v1` auth + resources + conventions (depends on 2,3,6).
8. **Stage 8 — Attendance & participation (C4).** lecture_sessions, attendance_records (depends on 6,7).
9. **Stage 9 — Synchronization (B5, C6).** devices, outbox, checkpoints, push/pull (depends on 8).
10. **Stage 10 — Security, testing, production readiness (C7, C8, A5).** Rate limits, reset, TOTP, tests, logging.
11. **Stage 11 — Low-priority cleanup (D1–D5).** Anytime after 1.

Dependency notes: Stages 2–3 must precede 4–9. Stage 7 must precede 8–9. Stage 1 is independent and first.

---

## 8. Per-correction detail

> Each item: Finding · Severity · Verified cause · Affected files · Solution · Dependencies · DB implications · Security implications · Verification · Stage.

**A1 Login redirect loop** · Critical · `attemptLogin`→`route('dashboard')`=`/`; `DashboardController`→`login`; guest middleware→`dashboard`. · `app/Http/Controllers/Auth/LoginController.php:31`, `app/Http/Controllers/Web/Dashboard/DashboardController.php:12`, `routes/web/public.php:7`. · Redirect to role-based dashboard; make `/` render a landing or redirect by role without bouncing. · Stage 3 (role model) or Stage 1 (minimal: redirect to `/admin/dashboard`). · DB: none. · Security: prevents auth bypass confusion. · Verify: login as each role reaches correct page; `php artisan test` green. · Stage 1/3.

**A2 Invalid login validation + remember** · High · `'password'=>'required|password'` invalid rule; `remember` ignored. · `LoginController.php:22-31`. · Use `required|string`; `Auth::login($user, $request->boolean('remember'))`. · none. · DB: none. · Security: correct validation. · Verify: feature test. · Stage 1.

**A3 No rate limiting** · High · no `throttle`. · `routes/web/auth.php`, `routes/api.php`, `bootstrap/app.php`. · Add `throttle:` to login/API. · none. · DB: cache store. · Security: brute-force mitigation. · Verify: repeated attempts 429. · Stage 1 (login) / 10 (API).

**A4 Public registration** · High · route+view exist; no provisioning. · `routes/web/auth.php:16-17`, `RegisterController.php`. · Remove public register or gate to institution-admin provisioning. · Stage 3. · DB: users/role_user. · Security: no self-registration. · Verify: route removed/403. · Stage 3.

**A5 Tests failing / none** · High · default `ExampleTest` 302≠200; no domain tests. · `tests/*`. · Fix default test; add feature/unit tests per stage. · per stage. · DB: test DB. · Security: regression safety. · Verify: `php artisan test`. · Stage 1 + each stage.

**A6 Session cookie not Secure** · Medium · `SESSION_SECURE_COOKIE` null. · `config/session.php:172`, `.env`. · Set secure in production. · none. · DB: none. · Security: cookie hardening. · Verify: cookie has Secure flag. · Stage 10.

**B1 Domain schema** · Critical · only default migrations; models empty. · `database/migrations/*`, `app/Models/*`. · Add migrations per §3; fill models. · none (foundational). · DB: all §3 tables. · Security: isolation indexes. · Verify: migrate fresh + rollback; model tests. · Stage 2.

**B2 User/Sanctum/roles** · Critical · no `HasApiTokens`; no role columns. · `app/Models/User.php`, migrations, `config/sanctum.php`. · Add trait, role/status, role_user. · B1. · DB: users/role_user/roles/permissions. · Security: token auth. · Verify: token create/revoke tests. · Stage 3.

**B3 Authorization/isolation** · Critical · routes only auth,verified; policies empty. · `routes/web/*`, `app/Policies/*`, new middleware. · Policies + `role:`/`institution` middleware. · B2. · DB: role_user. · Security: tenant isolation. · Verify: cross-institution 403 tests. · Stage 3.

**B4 API conventions** · High · no API structure. · `routes/api/v1.php`, new controllers/resources. · Envelope/pagination/errors. · B2. · DB: read models. · Security: consistent authn. · Verify: contract tests. · Stage 7.

**B5 Sync foundations** · High · stubs only. · `app/Models/{Device,SyncChange,SyncCheckpoint}.php`, migrations. · Outbox/checkpoint/idempotency. · B1,C4. · DB: §3.16–3.18. · Security: per-device scoping. · Verify: push/pull idempotency tests. · Stage 9.

**C1–C8** (institution admin, academics, staff/student/courses, attendance, API endpoints, sync, reset/2FA) · High/Medium · unimplemented. · respective modules. · Build per stage. · B1–B3. · DB: §3. · Security: per-feature. · Verify: feature tests. · Stages 4–10.

**D1–D5** cleanup · Low · vestigial/duplicate/inconsistent files. · `database/database.sqlite`, `CLAUDE.md`, `MainController`, `Actions.php`, `layout.footer.php`. · Remove/rename/document. · none. · DB: none. · Security: none. · Verify: build/tests. · Stage 11.

---

## Implementation dependency order (summary)

`Stage 1 (A1–A6)` → `Stage 2 (B1)` → `Stage 3 (B2,B3)` → `Stage 4 (C1)` → `Stage 5 (C2)` → `Stage 6 (C3)` → `Stage 7 (B4,C5)` → `Stage 8 (C4)` → `Stage 9 (B5,C6)` → `Stage 10 (A5,C7,C8)` → `Stage 11 (D)`.

---

## Unresolved questions (need decisions before implementation)

1. **Membership vs roles:** single `institution_user` table, or separate `role_user` pivot? (Affects §3.3/3.4.)
2. **Participation:** distinct `participation_records` table, or fold into `attendance_records`? (§3.15.)
3. **Super Admin scope:** platform-only, or can a super admin also own an institution?
4. **Token expiration:** fixed `SANCTUM_EXPIRATION`, or per-device refresh tokens?
5. **Lecturer login identity:** email vs staff number for Flutter login?
6. **Institution suspension:** immediate token revocation + data freeze semantics?
7. **Conflict policy:** server-wins always, or field-level merge for attendance?
8. **Node/Vite:** install Node to keep Vite, or standardize on static `public/uniattend` assets only?
9. **Public registration:** remove entirely, or keep an invite-only admin flow?
10. **2FA:** TOTP scope (all users or admins only) and recovery-code policy?

---

**No corrections were applied. Awaiting approval before implementing any stage.**