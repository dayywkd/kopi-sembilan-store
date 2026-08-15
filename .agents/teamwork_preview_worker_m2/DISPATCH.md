## 2026-08-09T11:14:06Z
Implement requirements R3 (Security Hardening & Rate Limiting) and R4 (Performance Optimization & Production Commands).

Task Details:

1. Payment Proof Upload Hardening (R3):
   - In `app/Http/Controllers/OrderController.php` (`uploadPaymentProof` method):
     - Update validation rules for `payment_proof`: `['required', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:2048']` (2MB limit).
     - Store the uploaded file using a randomized UUID filename:
       `$filename = (string) \Illuminate\Support\Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());`
       `$path = $file->storeAs('payment-proofs', $filename, 'public');`

2. Rate Limiting Middleware (R3):
   - In `routes/web.php`:
     - Add `middleware('throttle:10,1')` to `POST /api/validate-coupon` (`OrderController::validateCoupon`).
     - Add `middleware('throttle:5,1')` to `POST /login` (fixing current `HighPriorityFeaturesTest` failure).

3. Database Indexes Migration (R4):
   - Create a new migration file `database/migrations/2026_08_09_000000_add_indexes_to_orders_and_users_tables.php`:
     - Add index for `orders.status`, `orders.email`, `orders.phone`.
     - Add index for `users.phone`.
     - Implement both `up()` and `down()` methods cleanly.

4. Route Closure Refactoring for Route Cache (R4):
   - In `app/Http/Controllers/HomeController.php` (or existing controller):
     - Add methods `maintenance()`, `testError($code)`, `switchLanguage($locale)`.
   - In `routes/web.php`:
     - Replace the 3 inline Closure routes (`/maintenance`, `/test-error/{code}`, `/lang/{locale}`) with controller calls (`[HomeController::class, 'maintenance']`, etc.).
   - Verify `php artisan route:cache` succeeds without closure serialization errors.

5. Test & Verify:
   - Run `php artisan migrate` (or verify migration works in test environment).
   - Run `php artisan route:cache` and `php artisan config:cache` to confirm cache commands succeed.
   - Run `php artisan test` (or `vendor/bin/phpunit`).

6. Output:
   - Write a detailed handoff report to `c:/Users/ASUS/Project E-Commerce Toko Kopi 9/.agents/teamwork_preview_worker_m2/handoff.md`.
   - Send a message to parent orchestrator upon completion.
