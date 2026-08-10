# Comprehensive Survey Report: R2 (Automated Testing Suite & State/Business Logic)

## 1. Observation

### 1.1 Test Framework & Existing Test Suite
- **Test Framework**: PHPUnit `11.5.50` (configured in `composer.json` line 26). Pest PHP is **not** currently installed in `require-dev`.
- **Test Configuration**: `phpunit.xml` (lines 20-35) uses in-memory SQLite (`DB_DATABASE=:memory:`), `QUEUE_CONNECTION=sync`, `MAIL_MAILER=array`, and `CACHE_STORE=array`.
- **Existing Test Files**:
  - `tests/TestCase.php` (Base test class)
  - `tests/Unit/ExampleTest.php` (Basic sanity unit test)
  - `tests/Feature/ExampleTest.php` (Basic HTTP status 200 test for `/`)
  - `tests/Feature/HighPriorityFeaturesTest.php` (5 feature tests for payment proof, invoice download, payment proof permissions, and auth rate-limiting)
- **Current Test Execution Status**:
  - Running `vendor/bin/phpunit` or `php artisan test` results in **4 PASSED, 3 FAILED** out of 7 total tests:
    1. **FAIL**: `test_customer_can_upload_payment_proof_and_order_awaits_verification` (`tests/Feature/HighPriorityFeaturesTest.php:26`) — Assert redirect expected `route('order.tracking', $order->uuid)` but `OrderController::uploadPaymentProof()` executes `redirect()->back()`, which defaulted to root URL `http://127.0.0.1:8000`.
    2. **FAIL**: `test_invoice_endpoint_downloads_a_pdf` (`tests/Feature/HighPriorityFeaturesTest.php:64`) — Asserting `$this->assertStringStartsWith('%PDF-1.4', $response->getContent())` fails because DomPDF generates PDF headers starting with `%PDF-1.3` (or `%PDF-1.7`).
    3. **FAIL**: `test_high_risk_auth_posts_have_five_per_minute_throttle` (`tests/Feature/HighPriorityFeaturesTest.php:92`) — Asserts `POST /login` has `throttle:5,1` middleware, but `routes/web.php:55` currently lacks the `middleware('throttle:5,1')` declaration.

### 1.2 Checkout & Order Creation Flow Logic
- **Controller**: `app/Http/Controllers/OrderController.php` (lines 38–335, `process()`).
- **Validation**: `app/Http/Requests/CheckoutRequest.php` validates user details, delivery method (`courier` vs `pickup`), payment method, postal code, and cart payload.
- **Cart Calculation & Pricing**:
  - Items parsed from DB (`CartItem` model) or JSON string `cart_data`.
  - Item price checked against `Product` price or variant price inside JSON column `Product::$sizes` (`OrderController.php:75-82`).
  - Total weight calculated in grams (`OrderController.php:93-95` via `parseWeightInGrams()`).
- **Coupon Validation & Discount Application**:
  - Model: `app/Models/Coupon.php` (lines 28–47, `discountFor()`).
  - Validates: `is_active`, `minimum_subtotal`, `expires_at`, and `usage_limit`.
  - Calculates discount (fixed amount or percentage) capped at subtotal: `$totalPaid = max(0, $subtotal - $discountAmount) + $shippingCost;` (`OrderController.php:222`).
  - `used_count` incremented on successful order placement (`OrderController.php:288`).
  - Standalone validation endpoint: `POST /api/validate-coupon` handled by `OrderController::validateCoupon()` (`OrderController.php:964-1021`).
- **Initial Status Assignment**:
  - `Order::create()` explicitly assigns `'status' => 'Awaiting Payment'` (`OrderController.php:267`).

### 1.3 State Machine Logic & Status Transitions
- **Package**: `spatie/laravel-model-states` (version `^2.12`).
- **Model Integration**: `app/Models/Order.php` (line 14 `use HasStates;`, line 48 `'status' => OrderStatus::class`).
- **State Configuration**: `app/States/Order/OrderStatus.php` (lines 10–36):
  - Default state: `AwaitingPayment::class`
  - Registered States in `app/States/Order/`: `AwaitingPayment`, `AwaitingVerification`, `Paid`, `Packing`, `Shipped`, `Delivered`, `Cancelled`.
  - Transition Rules:
    - `Awaiting Payment` ➔ `Awaiting Verification`, `Paid`, `Cancelled`
    - `Awaiting Verification` ➔ `Paid`, `Cancelled`
    - `Paid` ➔ `Packing`, `Shipped`, `Cancelled`
    - `Packing` ➔ `Shipped`, `Cancelled`
    - `Shipped` ➔ `Delivered`, `Cancelled`
  - Terminal States: `Delivered` and `Cancelled` (no outgoing transitions permitted).
- **Invalid Transition Handling**:
  - Calling `$order->status->transitionTo(InvalidState::class)` or assigning an unpermitted status via `$order->status = 'Delivered'` on save throws `Spatie\ModelStates\Exceptions\TransitionNotFound`.

### 1.4 Stock Management Logic
- **Stock Reduction**:
  - In `OrderController.php` (lines 276–284), order placement iterates over `itemsToSave` and updates `Product::$stock`:
    `$newStock = max(0, $product->stock - $itemData['quantity']);`
- **Sold Out Handling**:
  - If `$newStock === 0`, `$updateData['status'] = 'SOLD OUT'` is set (`OrderController.php:281`).
  - `Product.php` model boot observer (lines 19–25) also enforces `if ($product->stock <= 0) $product->status = 'SOLD OUT';`.
- **Overselling / Stock Checks**:
  - Before database commit, `OrderController.php` (lines 67–88) verifies:
    1. Product status is not `'SOLD OUT'`.
    2. Available stock >= requested quantity (`if ($product->stock < $quantity) throw new \Exception(...)`).

### 1.5 Payment Proof Upload Logic
- **Endpoint**: `POST /order/payment/{uuid}/proof` (`routes/web.php:38`).
- **Controller Action**: `OrderController::uploadPaymentProof()` (`OrderController.php:359–396`).
- **Validation**: Enforces status must be `Awaiting Payment` or `Awaiting Verification`. Currently validates `'mimes:jpg,jpeg,png,pdf,webp'`, `'max:4096'`. (Note: R3 requires tightening size limit to 2MB / `max:2048`).
- **Storage & State Change**: Saves file to `storage/app/public/payment-proofs/` with auto-generated hash/UUID filename and updates order status to `'Awaiting Verification'`.

### 1.6 Biteship Webhook Integration Logic
- **Endpoint**: `POST /api/webhooks/biteship` (`routes/web.php:51`).
- **Controller**: `app/Http/Controllers/BiteshipWebhookController.php` (lines 15–126).
- **Order Lookup**: Matches order by `reference_id` (`transaction_id`) or `order_id` (`biteship_order_id`).
- **Status Mapping**:
  - Courier status `allocated`, `picking_up`, `picked_up`, `dropping_off` ➔ Order status `'Shipped'`
  - Courier status `delivered` ➔ Order status `'Delivered'`
  - Courier status `cancelled`, `rejected`, `courier_not_found` ➔ Order status `'Cancelled'`
- **Bypass / Quiet Updates**:
  - Uses `$order->updateQuietly($updates);` (`BiteshipWebhookController.php:120`) to write changes directly to the database. This bypasses model state machine observers, allowing external webhook status updates to take effect without triggering transition exceptions.
- **Idempotency & Resilience**:
  - Returns `HTTP 200` for ping requests (empty body) or unrecognized order IDs (`Order not found, ignored.`), preventing Biteship webhook retry floods.

---

## 2. Logic Chain

1. **Test Framework Selection**: PHPUnit is native and active in the repository (`phpunit.xml` & `phpunit/phpunit ^11.5`). All test classes should extend `Tests\TestCase` and use PHPUnit attributes or standard `test_*` method naming for seamless execution via `php artisan test`.
2. **Current Failures Remediation**: Before expanding test coverage for R2, the 3 existing test failures in `HighPriorityFeaturesTest.php` must be addressed:
   - Fix `uploadPaymentProof` redirect assertion or add `.from(route('order.tracking', ...))`.
   - Change PDF header assertion from `%PDF-1.4` to `%PDF-` to accommodate DomPDF variations.
   - Add `middleware('throttle:5,1')` to `POST /login` in `routes/web.php`.
3. **Automated Feature Tests Expansion for R2**:
   - To achieve 100% test coverage for R2 requirements, 5 focused feature test classes should be organized under `tests/Feature/`:
     - `CheckoutAndOrderCreationTest.php`: Cart calculation, variant prices, coupon discount deduction, initial status `Awaiting Payment`, and empty/invalid cart errors.
     - `OrderStatusStateMachineTest.php`: All valid state transitions (`Awaiting Payment` ➔ `Awaiting Verification` ➔ `Paid` ➔ `Packing` ➔ `Shipped` ➔ `Delivered` / `Cancelled`) and assertion of `Spatie\ModelStates\Exceptions\TransitionNotFound` on invalid jumps.
     - `StockManagementTest.php`: Product stock decrement, stock reaching 0 setting status to `SOLD OUT`, and prevention of overselling/insufficient stock checkout attempts.
     - `PaymentProofUploadTest.php`: File type validation, size limit rejection (>2MB), randomized UUID path verification, and status transition to `Awaiting Verification`.
     - `BiteshipWebhookIntegrationTest.php`: Status updates (`Shipped`, `Delivered`, `Cancelled`), tracking number assignment, `updateQuietly` state bypass, and handling missing/empty webhooks gracefully.

---

## 3. Caveats

- **No Model Factories for Order / Product / Coupon**: Only `UserFactory` currently exists. Feature tests must create model instances using `Product::create()`, `Coupon::create()`, `Order::create()` or introduce dedicated factories in `database/factories/`.
- **Database Driver**: Tests run against SQLite `:memory:`. Json column query behavior and transaction behavior in SQLite should be kept in mind when writing test fixtures.
- **DomPDF Versioning**: PDF output headers generated by DomPDF can vary between `%PDF-1.3`, `%PDF-1.4`, or `%PDF-1.7`. Tests should assert `%PDF-` prefix rather than a specific version substring.
- **R3 Middleware Interdependence**: `HighPriorityFeaturesTest` checks for rate-limiting middleware (`throttle:5,1`). Ensuring `routes/web.php` has appropriate rate-limit middleware is necessary for overall test suite compliance.

---

## 4. Conclusion

The Toko Kopi 9 codebase has a solid foundation for automated testing and state management:
- **Test Framework**: PHPUnit `11.5` with `phpunit.xml` configured for SQLite memory testing.
- **State Engine**: `spatie/laravel-model-states` cleanly governs Order status transitions.
- **Stock & Webhooks**: Centralized in `OrderController`, `Product`, and `BiteshipWebhookController` using `updateQuietly()` for webhook state overrides.

To fulfill R2 acceptance criteria ("Running `php artisan test` executes all test cases and returns 100% PASS with 0 failures"):
1. Fix the 3 failing tests in `tests/Feature/HighPriorityFeaturesTest.php`.
2. Add comprehensive feature tests covering Checkout Flow, State Machine Transitions, Stock Management, Payment Proof Upload, and Biteship Webhooks.

---

## 5. Verification Method

### 5.1 Test Execution Commands
- Run complete test suite:
  ```powershell
  php artisan test
  ```
  or
  ```powershell
  vendor/bin/phpunit
  ```
- Run specific R2 test modules:
  ```powershell
  php artisan test --filter=CheckoutAndOrderCreationTest
  php artisan test --filter=OrderStatusStateMachineTest
  php artisan test --filter=StockManagementTest
  php artisan test --filter=PaymentProofUploadTest
  php artisan test --filter=BiteshipWebhookIntegrationTest
  ```

### 5.2 Verification Criteria
- All tests execute synchronously under in-memory SQLite.
- Test suite output reports `OK (N tests, M assertions)` with 0 failures and 0 errors.
