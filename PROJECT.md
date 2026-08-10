# Project: Production Readiness Hardening & Automated Testing Suite

## Architecture
- Framework: Laravel 12 / PHP 8.2+ with PHPUnit 11.5
- State Machine: `spatie/laravel-model-states`
- Mail & Queue: `Illuminate\Contracts\Queue\ShouldQueue` via database queue connection
- Database: SQLite (testing), MySQL/PostgreSQL (production)

## Code Layout
- Mailables: `app/Mail/OrderCreated.php`, `app/Mail/OrderStatusChanged.php`
- Controllers: `app/Http/Controllers/OrderController.php`, `app/Http/Controllers/HomeController.php`, `app/Http/Controllers/BiteshipWebhookController.php`
- Routes: `routes/web.php`, `routes/api.php`
- Migrations: `database/migrations/2026_08_09_000000_add_indexes_to_orders_and_users_tables.php`
- Tests: `tests/Feature/`

## Feature Inventory
| # | Feature | Description | Milestone | Source |
|---|---------|-------------|-----------|--------|
| 1 | Async OrderCreated Mail | Convert OrderCreated to implement ShouldQueue | M1 | R1 |
| 2 | Async OrderStatusChanged Mail | Convert OrderStatusChanged to implement ShouldQueue | M1 | R1 |
| 3 | Payment Proof 2MB & UUID | Validate max 2MB & save as Str::uuid() in payment-proofs | M2 | R3 |
| 4 | Rate Limiting Middleware | Add throttle to coupon validation and login routes | M2 | R3 |
| 5 | DB Indexes Migration | Add indexes for orders.status, orders.email, orders.phone, users.phone | M2 | R4 |
| 6 | Route Cache Readiness | Refactor route closures in routes/web.php to HomeController | M2 | R4 |
| 7 | Fix Existing Test Suite | Fix 3 failing tests in HighPriorityFeaturesTest.php | M3 | R2 |
| 8 | Checkout & Order Feature Test | Feature tests for cart, coupons, initial Awaiting Payment state | M3 | R2 |
| 9 | State Machine Feature Test | Feature tests for valid state transitions and TransitionNotFound exceptions | M3 | R2 |
| 10 | Stock Management Feature Test | Feature tests for stock reduction, SOLD OUT status, overselling prevention | M3 | R2 |
| 11 | Payment Proof Upload Test | Feature tests for 2MB limit, MIME types, UUID naming, status update | M3 | R2 |
| 12 | Biteship Webhook Feature Test | Feature tests for webhook mapping, tracking number, updateQuietly | M3 | R2 |
| 13 | Cache & Command Verification | Verify artisan config/route/view/event cache and php artisan test 100% pass | M4 | R2/R4 |

## Milestones
| # | Name | Scope | Dependencies | Status |
|---|------|-------|-------------|--------|
| 1 | M1: Async Queue & Mail Worker | Implement ShouldQueue on OrderCreated and OrderStatusChanged | none | DONE |
| 2 | M2: Security Hardening & Performance | Payment proof UUID/2MB, rate limiting, DB indexes, route cache refactoring | M1 | DONE |
| 3 | M3: Automated Feature Testing Suite | Fix existing tests & implement 5 new comprehensive feature test classes | M1, M2 | DONE |
| 4 | M4: Final Optimization & E2E Audit | Run cache commands, execute full php artisan test (100% PASS), audit verification | M1, M2, M3 | DONE |

## Interface Contracts
### Order ↔ Mail
- `OrderCreated` & `OrderStatusChanged` must implement `Illuminate\Contracts\Queue\ShouldQueue`.
- Dispatched via `Mail::to($order->email)->send(new OrderCreated($order))`.

### Order ↔ Payment Proof Storage
- Uploaded files stored at `storage/app/public/payment-proofs/{uuid}.{ext}`.
- Maximum size 2048 KB (2MB).
