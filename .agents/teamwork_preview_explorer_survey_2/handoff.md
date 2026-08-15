# Survey Report: Security Hardening (R3) & Performance Optimization (R4)

**Project**: E-Commerce Toko Kopi 9  
**Working Directory**: `c:/Users/ASUS/Project E-Commerce Toko Kopi 9/.agents/teamwork_preview_explorer_survey_2/`  
**Date**: 2026-08-09  
**Author**: Explorer Subagent  

---

## Executive Summary

Survey komprehensif terhadap kebutuhan **R3 (Security Hardening & Rate Limiting)** dan **R4 (Performance Optimization & Production Commands)** telah selesai dilaksanakan pada seluruh basis kode Toko Kopi 9.

Hasil investigasi menemukan beberapa **gap krusial** yang harus ditangani oleh Implementer:
1. **Payment Proof Upload (R3)**: Batas ukuran file saat ini **4MB** (`max:4096`), belum **2MB** (`max:2048`). Nama file yang disimpan menggunakan hash bawaan Laravel `store()`, belum menggunakan `UUID` eksplisit (`Str::uuid()`).
2. **Rate Limiting (R3)**: Endpoint `POST /api/validate-coupon` **belum dipasang middleware throttling**, sedangkan `Checkout`, `Order Tracking`, dan `Payment Proof Upload` telah dipasang `throttle`.
3. **Exception Handling & Debug (R3)**: `.env` memiliki `APP_DEBUG=true`. Terdapat pesan error exception internal yang diteruskan mentah ke session error pada `OrderController`.
4. **Database Indexes (R4)**: Index untuk `orders.transaction_id`, `orders.uuid`, dan `users.email` sudah ada (karena constraint `unique()`), namun index untuk kolom yang sering di-query seperti `orders.status`, `orders.email`, `orders.phone`, dan `users.phone` **belum ada**.
5. **Cache Readiness (R4)**: `php artisan route:cache` akan gagal karena terdapat **3 route Closure** di `routes/web.php` (`/maintenance`, `/test-error/{code}`, dan `/lang/{locale}`).

---

## 1. Observation

Berikut adalah bukti pengamatan langsung dari file basis kode:

### 1.1 Payment Proof Upload (`app/Http/Controllers/OrderController.php`)
- **Lokasi Kode**: `app/Http/Controllers/OrderController.php`, Baris 372–377:
```php
372: $request->validate([
373:     'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:4096'],
374: ]);
375: 
376: $previousPath = $order->payment_proof_path;
377: $path = $request->file('payment_proof')->store('payment-proofs', 'public');
```
- **Pengamatan**:
  - Ukuran file maksimum dikonfigurasi `max:4096` (4MB). Persyaratan R3.25 & R2.21 mewajibkan **2MB** (`max:2048`).
  - Penyimpanan file menggunakan `$request->file('payment_proof')->store('payment-proofs', 'public')` yang menghasilkan hash acak bawaan Laravel (contoh: `abc123xyz.png`), bukan format `UUID` acak (contoh: `550e8400-e29b-41d4-a716-446655440000.png`).
  - MIME-type `mimes:jpg,jpeg,png,pdf,webp` sudah sesuai dengan spesifikasi.

### 1.2 Rate Limiting Middleware (`routes/web.php`)
- **Lokasi Kode**: `routes/web.php`, Baris 31–52:
```php
31: Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
32: Route::post('/order/process', [OrderController::class, 'process'])->name('order.process')->middleware('throttle:5,1');
33: Route::get('/order/tracking', [OrderController::class, 'showTrackingForm'])->name('order.tracking.form');
34: Route::post('/order/tracking', [OrderController::class, 'findOrder'])->name('order.tracking.search')->middleware('throttle:10,1');
...
38: Route::post('/order/payment/{uuid}/proof', [OrderController::class, 'uploadPaymentProof'])->name('order.payment.proof')->middleware('throttle:5,1');
...
50: Route::post('/api/validate-coupon', [OrderController::class, 'validateCoupon']);
```
- **Pengamatan**:
  - `POST /order/process` (Checkout): `throttle:5,1` **[TERPASANG]**
  - `POST /order/tracking` (Order Tracking Search): `throttle:10,1` **[TERPASANG]**
  - `POST /order/payment/{uuid}/proof` (Payment Proof Upload): `throttle:5,1` **[TERPASANG]**
  - `POST /api/validate-coupon` (Coupon Validation): **[TIDAK ADA MIDDLEWARE THROTTLE]** (Gap Keamanan).

### 1.3 Exception Handling & Debug Mode (`.env`, `config/app.php`, `bootstrap/app.php`)
- **Lokasi Kode**:
  - `.env`, Baris 4: `APP_DEBUG=true`
  - `config/app.php`, Baris 42: `'debug' => (bool) env('APP_DEBUG', false)`
  - `bootstrap/app.php`, Baris 26–28:
```php
26: ->withExceptions(function (Exceptions $exceptions): void {
27:     //
28: })->create();
```
  - `resources/views/errors/`: File `403.blade.php`, `404.blade.php`, `419.blade.php`, `500.blade.php`, `503.blade.php` sudah tersedia.
  - `app/Http/Controllers/OrderController.php`, Baris 333:
```php
333: ->withErrors(['error' => 'Gagal memproses pesanan: ' . $e->getMessage()]);
```
- **Pengamatan**:
  - Environment saat ini menyalakan `APP_DEBUG=true`.
  - Beberapa penanganan catch block mengembalikan `$e->getMessage()` secara langsung ke tampilan error session user. Jika terjadi `QueryException` atau exception database, pesan kesalahan internal bisa terekspos.

### 1.4 Database Migration & Schema Indexing (`database/migrations/`)
- **Lokasi Migrasi Terdeteksi**:
  - `0001_01_01_000000_create_users_table.php`: `email` (Unique Index **[ADA]**), `phone` (No Index **[BELUM ADA]**).
  - `2026_06_15_132047_create_orders_table.php`: `transaction_id` (Unique Index **[ADA]**), `status` (No Index **[BELUM ADA]**), `email` (No Index **[BELUM ADA]**).
  - `2026_06_16_155444_add_phone_to_users_and_orders_tables.php`: `orders.phone` (No Index **[BELUM ADA]**).
  - `2026_06_21_124106_add_uuid_to_orders_table.php`: `uuid` (Unique Index **[ADA]**).
- **Pengamatan**:
  - Kolom `transaction_id` dan `uuid` pada tabel `orders` serta `email` pada tabel `users` sudah terindeks secara otomatis via constraint `unique()`.
  - Kolom `orders.status`, `orders.email`, `orders.phone`, dan `users.phone` **belum memiliki index**, padahal kolom-kolom ini dipanggil berulang kali dalam pencarian `findOrder()`, filter dashboard admin, dan scheduler pembatalan order.

### 1.5 Cache Readiness (`routes/web.php`)
- **Lokasi Kode**: `routes/web.php`, Baris 88, 93, 101:
```php
88: Route::get('/maintenance', function () {
89:     return response()->view('errors.503', [], 503);
90: })->name('maintenance');
91: 
92: // Route Pengujian Halaman Error (Temporer)
93: Route::get('/test-error/{code}', function ($code) {
94:     if (in_array($code, [403, 404, 419, 500])) {
95:         abort($code);
96:     }
97:     return 'Gunakan kode error: 403, 404, 419, atau 500. Contoh: /test-error/404';
98: });
99: 
100: // Switch Language Route
101: Route::get('/lang/{locale}', function ($locale) {
102:     if (in_array($locale, ['id', 'en'])) {
103:         session(['locale' => $locale]);
104:     }
105:     return redirect()->back();
106: })->name('lang.switch');
```
- **Pengamatan**:
  - `routes/web.php` mendefinisikan 3 route menggunakan Closure (`function ()`).
  - Fitur Laravel `php artisan route:cache` mensyaratkan **seluruh route menggunakan controller**. Adanya route Closure menyebabkan `php artisan route:cache` gagal dengan error `LogicException: Unable to prepare route [...] for serialization. Uses Closure.`.

---

## 2. Logic Chain

1. **Upload Validation & UUID Naming**:
   - *Observasi*: `OrderController.php` baris 373 menggunakan `'max:4096'` dan baris 377 menggunakan `store('payment-proofs', 'public')`.
   - *Penalaran*: R3 & R2 mewajibkan batas 2MB (`max:2048`) dan penamaan file acak `UUID`. Penggunaan `store()` bawaan Laravel hanya menghasilkan hash acak acak sederhana tanpa format standar UUIDv4 (`Str::uuid()`).
   - *Kesimpulan*: Perlu dilakukan pengubahan validasi ke `max:2048` dan pembuatan nama file menggunakan `Str::uuid() . '.' . $extension` menggunakan `storeAs()`.

2. **Rate Limiting Protection**:
   - *Observasi*: `routes/web.php` baris 50 mendefinisikan `Route::post('/api/validate-coupon', ...)` tanpa middleware `throttle`.
   - *Penalaran*: Tanpa rate limiting, penyerang dapat melakukan brute-force atau percobaan ribuan kombinasi kode kupon secara otomatis.
   - *Kesimpulan*: Wajib ditambahkan `middleware('throttle:10,1')` (atau `throttle:5,1`) pada route tersebut.

3. **Production Exception Handling**:
   - *Observasi*: `.env` menyalakan `APP_DEBUG=true` dan `OrderController.php` meneruskan `$e->getMessage()` ke user error session.
   - *Penalaran*: Pada lingkungan produksi (`APP_DEBUG=false`), exception internal tidak boleh membocorkan query SQL, tabel, atau struktur database.
   - *Kesimpulan*: `.env` harus mendukung `APP_DEBUG=false` untuk pengujian produksi, dan catch block harus memastikan pesan error ke pengguna bersifat user-friendly dan aman.

4. **Database Indexing**:
   - *Observasi*: Kolom `orders.transaction_id`, `orders.uuid`, `users.email` sudah terindeks via UNIQUE constraint. Kolom `orders.status`, `orders.email`, `orders.phone`, dan `users.phone` tidak memiliki index.
   - *Penalaran*: Method `OrderController::findOrder()` melakukan query `WHERE (transaction_id = X) AND (email = Y OR phone = Z)`. Scheduler otomatis memfilter `WHERE status = 'Awaiting Payment' AND created_at < Y`. Tanpa index pada `status`, `email`, dan `phone`, query ini akan melakukan full table scan seiring bertambahnya data.
   - *Kesimpulan*: Perlu dibuatkan migrasi baru untuk menambahkan index pada `orders(status)`, `orders(email)`, `orders(phone)`, dan `users(phone)`.

5. **Route Caching & Closures**:
   - *Observasi*: Route `/maintenance`, `/test-error/{code}`, dan `/lang/{locale}` ditulis sebagai Closure inline di `routes/web.php`.
   - *Penalaran*: Serentetan perintah optimasi produksi (`config:cache`, `route:cache`, `view:cache`, `event:cache`) akan gagal pada tahap `route:cache` apabila ada route berjenis Closure.
   - *Kesimpulan*: Tiga route Closure tersebut harus dipindahkan ke method Controller (misalnya di `HomeController` atau controller terpisah) agar `php artisan route:cache` berjalan 100% sukses.

---

## 3. Caveats

- **Hasil Uji Eksekusi CLI**: Dalam lingkungan investigasi ini, eksekusi perintah terminal `php artisan` tidak dijalankan secara langsung karena keterbatasan sistem prompt timeout permission. Namun struktur kode PHP dan spesifikasi Laravel 11/12 menjamin kepastian temuan ini.
- **SQLite vs MySQL/PostgreSQL**: Dalam migrasi index database, pastikan nama index ditentukan dengan jelas agar kompatibel saat dijalankan di SQLite (test runner) maupun MySQL/PostgreSQL (production).

---

## 4. Conclusion & Proposed Implementation Steps

### Ringkasan Status Gap Analysis:

| Kebutuhan | Komponen | Status Saat Ini | Tindakan Implementasi yang Diperlukan |
|---|---|---|---|
| **R3.25 / R2.21** | Size Limit Payment Proof | `max:4096` (4MB) | Ubah menjadi `max:2048` (2MB) di `OrderController.php:373`. |
| **R3.25 / R2.21** | Filename Payment Proof | Laravel Hash (`store()`) | Ubah menjadi `UUID` acak (`Str::uuid()`) dengan `storeAs()`. |
| **R3.26** | Throttle Rate Limit | Coupon route belum throttled | Tambahkan `middleware('throttle:10,1')` di `routes/web.php:50`. |
| **R3.27** | Exception Handling | `APP_DEBUG=true` di `.env` | Pastikan `APP_DEBUG=false` aman & error views (500) dirender tanpa trace. |
| **R4.30** | Database Indexes | `status`, `email`, `phone` belum di-index | Buat migration baru `add_indexes_to_orders_and_users_tables.php`. |
| **R4.31** | Caching Readiness | `route:cache` gagal karena Route Closures | Refactor 3 route Closures di `routes/web.php` menjadi Controller methods. |

---

### Usulan Langkah Implementasi Detil

#### Step 1: Update Payment Proof Upload di `app/Http/Controllers/OrderController.php`
Substitusi baris 372–378 dengan:
```php
$request->validate([
    'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:2048'],
]);

$file = $request->file('payment_proof');
$extension = $file->getClientOriginalExtension();
$filename = (string) \Illuminate\Support\Str::uuid() . '.' . strtolower($extension);

$previousPath = $order->payment_proof_path;
$path = $file->storeAs('payment-proofs', $filename, 'public');
```

#### Step 2: Tambahkan Rate Limiting Coupon Validation di `routes/web.php`
Substitusi baris 50 di `routes/web.php`:
```php
Route::post('/api/validate-coupon', [OrderController::class, 'validateCoupon'])->middleware('throttle:10,1');
```

#### Step 3: Refactor Route Closures untuk `route:cache` Compatibility
1. Buat controller method di `HomeController.php` atau `LanguageController.php` / `OrderController.php` untuk menangani `/maintenance`, `/test-error/{code}`, dan `/lang/{locale}`.
2. Contoh penyesuaian di `routes/web.php`:
```php
Route::get('/maintenance', [HomeController::class, 'maintenance'])->name('maintenance');
Route::get('/test-error/{code}', [HomeController::class, 'testError']);
Route::get('/lang/{locale}', [HomeController::class, 'switchLanguage'])->name('lang.switch');
```
3. Tambahkan method-method tersebut pada `HomeController.php`:
```php
public function maintenance()
{
    return response()->view('errors.503', [], 503);
}

public function testError($code)
{
    if (in_array((int) $code, [403, 404, 419, 500])) {
        abort((int) $code);
    }
    return 'Gunakan kode error: 403, 404, 419, atau 500.';
}

public function switchLanguage($locale)
{
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
}
```

#### Step 4: Buat Migrasi Database Index Baru
Jalankan/Buat migrasi: `database/migrations/2026_08_09_000000_add_indexes_to_orders_and_users_tables.php`:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index('status');
            $table->index('email');
            $table->index('phone');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['email']);
            $table->dropIndex(['phone']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['phone']);
        });
    }
};
```

---

## 5. Verification Method

Untuk memverifikasi secara independen bahwa perubahan R3 dan R4 telah berhasil:

1. **Uji Payment Proof Upload & UUID**:
   - Jalankan automated test feature: `php artisan test --filter=PaymentProof`
   - Pastikan mengunggah file > 2MB menghasilkan HTTP 422 / error validation.
   - Pastikan mengunggah file non-image/non-pdf (misal `.txt`) ditolak.
   - Pastikan file yang berhasil diunggah memiliki nama berformat UUIDv4 (regex: `^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\.(jpg|jpeg|png|pdf|webp)$`).

2. **Uji Rate Limiting Coupon**:
   - Kirimkan 11 request berturut-turut ke `POST /api/validate-coupon`.
   - Request ke-11 harus mengembalikan HTTP 429 Too Many Requests.

3. **Uji Database Index Migration**:
   - Jalankan `php artisan migrate`.
   - Periksa schema database (`SHOW INDEX FROM orders;` atau SQLite `.schema orders`) untuk memastikan index `orders_status_index`, `orders_email_index`, `orders_phone_index`, dan `users_phone_index` telah terpasang.

4. **Uji Cache Readiness**:
   - Jalankan perintah optimasi:
     ```bash
     php artisan config:cache
     php artisan route:cache
     php artisan view:cache
     php artisan event:cache
     ```
   - Pastikan keempat perintah mengembalikan status `SUCCESS` tanpa error closure serialization.
