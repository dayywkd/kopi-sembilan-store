# Original User Request

## 2026-08-09T11:04:28Z

# Teamwork Project Prompt — Production Readiness Hardening & Automated Testing Suite

Working directory: c:/Users/ASUS/Project E-Commerce Toko Kopi 9
Integrity mode: development

## Requirements

### R1. Asynchronous Queue & Mail Worker (`ShouldQueue`)
- Convert `App\Mail\OrderCreated` and `App\Mail\OrderStatusChanged` Mailables to implement `Illuminate\Contracts\Queue\ShouldQueue`.
- Ensure `QUEUE_CONNECTION` defaults to `database` with fallback handling, preventing mail delivery or SMTP latency from delaying user HTTP requests during checkout or payment confirmation.

### R2. Comprehensive Automated Testing Suite (Pest / PHPUnit)
- Create automated feature test classes in `tests/Feature/` covering:
  1. **Checkout & Order Creation Flow**: Testing cart checkout, total price calculation, coupon discount application, and initial status assignment (`Awaiting Payment`).
  2. **State Machine Transitions**: Testing valid transitions (`Awaiting Payment` -> `Awaiting Verification` -> `Paid` -> `Packing` -> `Shipped` -> `Delivered` / `Cancelled`) and asserting invalid state jumps fail gracefully.
  3. **Stock Management**: Asserting product stock decreases correctly upon order placement and preventing overselling / negative stock.
  4. **Payment Proof Upload**: Testing file upload validation (rejecting non-image/non-PDF files, enforcing 2MB limit, checking UUID filename renaming).
  5. **Biteship Webhook Integration**: Testing status updates from Biteship webhooks and quiet updates without breaking state transitions.

### R3. Security Hardening & Rate Limiting
- Enforce strict MIME-type validation (`jpg, jpeg, png, webp, pdf`) and 2MB size limit on payment proof uploads with random UUID file storage path.
- Verify rate limiting middleware on critical endpoints (Checkout, Order Tracking, Payment Proof Upload, Coupon Validation).
- Ensure exception handling safely hides internal trace details when `APP_DEBUG=false`.

### R4. Performance Optimization & Production Commands
- Add or verify database index migrations for frequently queried columns (`transaction_id`, `uuid`, `status`, `email`, `phone`).
- Verify cache readiness scripts (`php artisan config:cache`, `route:cache`, `view:cache`, `event:cache`).

## Acceptance Criteria

### Test Suite Pass
- [ ] Running `php artisan test` executes all test cases and returns 100% PASS with 0 failures.

### Asynchronous Queue Verification
- [ ] `OrderCreated` and `OrderStatusChanged` implement `ShouldQueue`.
- [ ] Checkout and payment confirmation return HTTP responses in under 500ms without blocking on external mail servers.

### Security & Hardening
- [ ] Uploading an invalid file format (e.g. `.txt` or `.exe`) or file > 2MB throws a validation error and rejects storage.
- [ ] Uploaded payment proof files are saved with randomized UUID filenames in `storage/app/public/payment-proofs/`.
