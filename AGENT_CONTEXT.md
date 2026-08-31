# Agent Context & Changelog

This file serves as the memory and context management for the AI agent working on this MultiTenant Laravel project. It tracks ongoing tasks, completed changes, and important project context.

## Current Objective
*

## Changelog

* **2026-08-30**: Optimized the **analytics forecasting + dynamic-pricing algorithms** (`AnalyticsController`) to remove redundant work:
  1. **Single bulk query for the forecast**: `calculateOccupancyForecast()` now runs **one** `Booking::get(['check_in','check_out'])` over the 60-day window and builds a `bookingsPerDate[date]` map in PHP (one entry per calendar day, incremented per covered night). The day-of-week weighting loop reads from that in-memory map instead of firing a `Booking::count()` per historical sample (killed the ~270-query N+1). The fallback average reuses the same map.
  2. **Reuse `$occupancyRate`**: `calculateDynamicPricing(int $totalRooms, float $occupancyRate)` now takes the occupancy rate already computed in `index()` instead of re-running `Room::count()` + a booking query via `currentOccupancyPct()` (helper deleted). `occupancy_pct` in the result is the passed value.
  3. **Caching**: the forecast is wrapped in `Cache::remember('analytics_occupancy_forecast_{tenant_id}', 30 min)` so it isn't recomputed every page load.

* **2026-08-30**: Added **Forecast Model Validation** for the reporting/testing chapter (`App\Services\ForecastValidationService` + `AnalyticsController@validateForecast`, route `tenant.analytics.validation`, Admin-only, linked from the analytics page). Runs a **rolling-origin backtest** over the last 14 days: for each test day it predicts occupancy from prior data only, both with the **naive baseline** (same day-of-week one week earlier) and the **weighted-decay model** (the live algorithm, λ=0.15, 60-day trailing window), then reports MAE/MAPE and % improvement. Uses the same single-query + in-memory date-index technique as the forecast. View at `tenant/analytics/validation.blade.php` (x-app-layout). Note: with the sparse demo data the model often ties or loses to naive — the view frames this honestly as a dataset-size limitation.

* **2026-08-30**: Fixed **logout on hotel subdomains** redirecting to the central login page and not actually logging out. Root cause: the logout form used `action="{{ route('logout') }}"`, but **every shared auth named route** (`logout`, `login`, `register`, `password.request`, `password.email`, `password.store`, `password.confirm`, `verification.send`) resolves to the **central** `127.0.0.1` route regardless of which subdomain the page is on (the central domain groups register these names last, so they win name resolution — same quirk as `route('dashboard')`). So the tenant form generated a URL pointing at `127.0.0.1:8000/logout`, which (a) cleared the central session — irrelevant, since the hotel user lives on the `tenant_session` cookie — and (b) redirected to the central login page, leaving the tenant session intact. Fix: replaced `route(...)` with `url('/...')` in the tenant-facing auth forms/links so they stay on the current host (logout in `layouts/navigation.blade.php` ×2 + `auth/verify-email.blade.php`, plus `register`, `forgot-password`, `reset-password`, `confirm-password`, and the login page's forgot-password link). **Rule: on tenant-facing views never build form actions/links from shared auth named routes; use `url('/path')`.** (`welcome.blade.php` is central-only, so its `route('login')`/`route('register')` are correct and unedited.)

* **2026-08-30**: Added **Analytics & Insights** page (`/analytics`, `tenant.analytics.index`, Admin-only) with two major algorithms:

  **Algorithm 1 — Dynamic Room Pricing** (`AnalyticsController@calculateDynamicPricing`): `suggested = base_price × occupancy_factor × day_factor × season_factor`.
  - `occupancy_factor`: <40% occupied → 0.85 (discount), 40–75% → 1.0 (base), >75% → 1.25 (premium).
  - `day_factor`: weekday 1.0, Fri/Sat 1.15.
  - `season_factor`: peak (Oct, Nov, Dec, Mar) 1.30; shoulder (Feb, Apr, May, Sep) 1.05; off-peak (Jan, Jun, Jul, Aug) 0.85.
  Returns a card per room type showing base vs. suggested price and % change.

  **Algorithm 2 — 30-Day Occupancy Forecast** (`AnalyticsController@calculateOccupancyForecast`): weighted 7-day rolling average over the last 60 days with exponential decay (λ=0.15, recent weeks weighted heavier), grouped by day-of-week, then a seasonal correction applied to the predicted month (peak +20%, off-peak −10%). Renders as an occupancy bar chart + per-day table (predicted bookings, occupancy %, High/Medium/Low status).

* **2026-08-30**: Implemented **maintenance task assignment** — when an admin files a maintenance ticket they now pick an assignee from the hotel's non-admin staff (`staff_id` on the existing `maintenance_tickets` table, no migration needed). New **My Tasks** page (`tenant.maintenance.my-tasks`) lets the assigned staff see their tickets and mark them **Ongoing** (`In Progress`) / **Done** (`Resolved`). `updateStatus()` now authorizes: only the assigned staff (statuses limited to In Progress/Resolved) or an Admin may change status. Admin sees the staff-selected status on the Maintenance index.

* **2026-08-30**: Fixed **staff login/logout redirects on tenant subdomains** — login was bouncing tenant users to the central super-admin dashboard and /login said "already logged in" after logout. Root cause: Laravel's default `RedirectIfAuthenticated` (the `guest` alias) called `route('dashboard')`, which resolves to the **central** named route regardless of host. Fix: custom `App\Http\Middleware\RedirectIfAuthenticated` registered as the `guest` alias in `bootstrap/app.php`; it redirects to `url('/dashboard')` so it stays on the current host. `AuthenticatedSessionController@destroy` now redirects to `url('/login')`. Session cookie isolation (`central_session` vs `tenant_session`) keeps multiple admins/staff logged in across hotels simultaneously, and logging out of a hotel does not log out the central admin.

* **2026-08-29**: Tuned `maxOutputTokens` to 800 — balanced optimum: prevents truncation for multi-hotel reports and calculations while avoiding wasteful quota spend that 2048 causes. System prompt + DB context consumes ~500–700 tokens; 800 output tokens covers worst-case hotel PMS responses with headroom.

* **2026-08-29**: Added staff counts to AI assistant DB context (total staff, admins, receptionists, housekeeping, staff role — counts only, never names/emails). Added security guardrails to system prompt blocking the AI from revealing passwords, password hashes, email addresses of staff/admin users, API keys, or any credential information regardless of who asks. `AiChatController` now queries live tenant DB stats (rooms, bookings, guests, revenue, housekeeping, maintenance) and injects them into the Gemini system prompt before every request. On tenant subdomains it shows only that tenant's data. On the central dashboard it pulls stats for all hotels. Temperature lowered to 0.4 for more factual answers.

* **2026-08-29**: Fixed session cross-contamination bug — logging out of a tenant subdomain was logging out the central admin too. Root cause: both domains shared the same session cookie name. Fix: created `App\Http\Middleware\TenantSessionCookie` which detects non-central domains and overrides `session.cookie` to `tenant_session` before the session starts. Middleware is **prepended globally** in `bootstrap/app.php` so it fires before the `web` middleware group boots the session. Central app keeps `central_session` cookie (set via `SESSION_COOKIE=central_session` in `.env`).

* **2026-08-29**: Fixed staff created from central admin unable to log into tenant dashboard. Root cause: double-hashed password. `StaffController@store` was calling `Hash::make()` AND the `User` model has `'password' => 'hashed'` cast which hashes again on save. Fixed in both `StaffController@store` and `TenantController@store` by passing plain password and letting the model cast handle hashing.

* **2026-08-29**: Fixed tenant admin role stored as `admin` (lowercase) — updated to `Admin` via tinker to be consistent with all other staff roles.

* **2026-08-29**: Deleted 6 duplicate/test central admin users (IDs 3–8). Only kept ID 2 (keshav@gmail.com, SuperAdmin). Reset password to `admin1234`.

* **2026-08-29**: Reset `newhotel` tenant admin password to `admin123` (admin@example.com).

* **2026-08-29**: Fixed AI Chat — correct model confirmed as `gemini-3.6-flash` (Google's own API error message told us to use it). Fixed invalid API key (was `AQ.` OAuth2 token, not an API key). Added per-HTTP-status-code error handling in controller so errors show meaningful messages in chat. Real Gemini API keys come from aistudio.google.com and start with `AIzaSy`.

* **2026-08-28**: Updated the AI Chat model to `gemini-3.6-flash` because `gemini-flash-latest` was returning a 503 error.

* **2026-08-27**: Completely bypassed local SSL certificate validation in PHP cURL using explicit CURLOPTs to fix `cURL error 28` timeout.

* **2026-08-27**: Fixed a cURL network timeout bug (`cURL error 28`) by forcing the Laravel Http client to use IPv4 and disabling SSL verification locally.

* **2026-08-27**: Upgraded Gemini API endpoint to `gemini-flash-latest` due to the older 1.5 model no longer being supported.

* **2026-08-27**: Removed `whitespace-pre-wrap` from AI chat widget to fix large unexpected gaps in the text layout.

* **2026-08-27**: Fixed AI chat widget text alignment (centering issue) and updated Gemini API model name to fix 404 error.

* **2026-08-27**: Switched Level 1 AI Chat widget to use the free Google Gemini API instead of OpenAI.

* **2026-08-27**: Created `AGENT_CONTEXT.md` to track agent changes and manage project context.

## Important Context to Remember

* **Project Structure**: This is a MultiTenant Hotel PMS system using Stancl Tenancy v3.
* **Layout**: All views must use `<x-app-layout>`. There is no `<x-tenant-layout>`.
* **Routing**: Central routes use `routes/web.php` and run on `127.0.0.1:8000`. Tenant routes use `routes/tenant.php` and run on tenant domains (e.g., `hotel-domain.localhost:8000`).
* **Database**: Uses Stancl Tenancy. Tenant migrations must be run with `php artisan tenants:migrate`. Each tenant has its own isolated database prefixed with `tenant` (e.g., `tenantFirst Hotel`).
* **Models**: `Room` model uses `type()` relationship to access its `RoomType`. Password model cast `'password' => 'hashed'` is active on `User` — never call `Hash::make()` before saving a password, the cast handles it.
* **Sessions**: Central app uses cookie `central_session` (set via `SESSION_COOKIE=central_session` in `.env`). Tenant subdomains use `tenant_session` (set by `TenantSessionCookie` middleware prepended globally). `SESSION_DOMAIN` must be empty (not `localhost`) or browser rejects cookies.
* **Roles**: Central admin users have role `SuperAdmin`. Tenant users have roles `Admin`, `Receptionist`, `Housekeeping`, `Staff`. Role middleware does case-insensitive comparison. Always store roles in title case (e.g., `Admin` not `admin`).
* **`guest` middleware is overridden**: the framework's default `RedirectIfAuthenticated` is replaced (registered as the `guest` alias in `bootstrap/app.php`) so already-logged-in users hitting `/login` are sent to `url('/dashboard')` on the **current** host — never `route('dashboard')`, which resolves to the central named route and would bounce tenant staff to the super-admin page. Never reintroduce `route('dashboard')` for tenant-facing redirects; use `url('/dashboard')` or `url('/login')`.
* **All shared auth named routes resolve to central**: `route('logout'|'login'|'register'|'password.request'|'password.email'|'password.store'|'password.confirm'|'verification.send'|'dashboard')` all generate URLs on the central `127.0.0.1` host, even when called from a tenant subdomain, because the central domain groups register those names last. On **tenant-facing** views and redirects, always use `url('/path')` (same-host) instead of these named routes.
* **Analytics**: `/analytics` (Admin-only) hosts the two major algorithms — Dynamic Pricing and Occupancy Forecasting (see Changelog 2026-08-30). Nav link named "Analytics", shown to all tenant users like Reports.
* **AI Assistant**: Uses Google Gemini API (`gemini-3.6-flash` model). API key is stored as `GEMINI_API_KEY` in `.env`. Keys must come from aistudio.google.com (start with `AIzaSy`). The assistant is DB-aware — it queries live tenant stats and injects them into the system prompt on every request. `maxOutputTokens` is 800 (optimal balance — not truncating, not wasteful). `temperature` is 0.4 (factual).
* **Tenants in DB**: SagarMatha Hills (1501), Patan (1505), newhotel (First Hotel), Royal Hotel (Royal-Hotel).

## Pending Tasks
* [ ]
