# Laporan Pengujian Terotomasi — Modul 5 (Toko Kopi Sembilan)

| Bidang | Detail |
| :--- | :--- |
| **Report ID** | `AUTO-TKS-WEB-MOD5-01` |
| **Nama Praktikan** | Uday Abdul Rozaq Wakid (`202310370311272`) — PKPL B |
| **Aplikasi (SUT)** | Toko Kopi Sembilan (`tokokopisembilan.com` — Laravel 12 / PHP 8.2.20) |
| **Platform / Tool** | Web / **Cypress v16.5.1** (Electron 150 Headless, Edge `158.0.4370.61` terdeteksi) |
| **Tanggal Eksekusi** | `2026-12-10` |
| **URL SUT Lokal** | `http://127.0.0.1:8000` (SQLite terisolasi `migrate:fresh --seed`, `BITESHIP_MOCK=true`, `MAIL_MAILER=log`) |
| **Repositori (Testing)** | https://github.com/dayywkd/kopi-sembilan-store/tree/testing |
| **Rekaman Video Demo** | `docs/evidence_modul_5/DEMO_FULL_SUITE_MODUL_5_TOKO_KOPI_SEMBILAN.mp4` (`01:34`, 2366 frame) |

---

## 1. Environment & Kesiapan Eksekusi

- **OS**: Microsoft Windows 11 Home Single Language 64-bit (`10.0.26300`)
- **Node.js & npm**: `v24.20.0` / `11.19.0`
- **Cypress**: `package: 16.5.1`, `binary: 16.5.1`, `Electron: 43.8.4`, `Bundled Node: 24.22.1`
- **Browser terdeteksi (`npx cypress info`)**: `Microsoft Edge 158.0.4370.61` (eksekusi utama dijalankan dengan Electron 150 headless bawaan Cypress)
- **Konfigurasi Global**: [cypress.config.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress.config.js) (`baseUrl: http://127.0.0.1:8000`, `viewportWidth: 1440`, `viewportHeight: 900`, `video: true`, `screenshotOnRunFailure: true`)

---

## 2. Daftar Spec & Skenario Terotomasi (12 Skenario / 4 Alur)

| No | ID Traceability | Skenario | Expected Result | File Script | Status | Durasi |
| :---: | :--- | :--- | :--- | :--- | :---: | :---: |
| 1 | `TCond-002` | Negatif Registrasi: password `< 8` karakter | Tetap `/register`, muncul `.bg-red-50` min. 8 karakter | [TC-AUTH-01.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-AUTH-01.cy.js) | **Pass** | `6108ms` |
| 2 | `TCond-001` | Positif Registrasi: customer baru valid | Redirect `/customer/dashboard`, tampil `Your Dashboard` & `LOGOUT` | [TC-AUTH-01.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-AUTH-01.cy.js) | **Pass** | `3049ms` |
| 3 | `TCond-007` | Negatif Login: password salah | Tetap `/login`, error kredensial pada `.bg-red-50` | [TC-AUTH-01.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-AUTH-01.cy.js) | **Pass** | `2533ms` |
| 4 | `TCond-005` | Positif Login `budi@gmail.com` & Logout | Masuk `/customer/dashboard` -> klik `LOGOUT` -> `/` | [TC-AUTH-01.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-AUTH-01.cy.js) | **Pass** | `5086ms` |
| 5 | `TCond-010` | Beranda & Search Overlay kata kunci `"Nayara"` | Redirect `/shop?search=Nayara`, tampil `Nayara` `Rp 70.000` | [TC-KATALOG-02.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-KATALOG-02.cy.js) | **Pass** | `10364ms` |
| 6 | `TCond-011` | Negatif Search `"KopiTidakAdaXYZ999"` | `0` produk & empty state pada `#product-grid` | [TC-KATALOG-02.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-KATALOG-02.cy.js) | **Pass** | `1540ms` |
| 7 | `TCond-012` | Drawer Filter `ESPRESSO` + `price_asc` | Query `sort=price_asc`, kartu `Kalena` `SOLD OUT` `disabled` | [TC-KATALOG-02.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-KATALOG-02.cy.js) | **Pass** | `3015ms` |
| 8 | `TCond-013` | Detail `/product/nayara` varian `200gr` + Add to Bag | Harga ke `Rp. 134.000`, `POST /cart/sync` 200, badge=`1` | [TC-KATALOG-02.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-KATALOG-02.cy.js) | **Pass** | `2280ms` |
| 9 | `TC-BVA-02` | Keranjang: Qty `0` ditolak & `+` ubah subtotal | Qty `0` reset `1` + error; klik `+` jadi `2` (`Rp. 268.000`) | [TC-CHECKOUT-03.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-CHECKOUT-03.cy.js) | **Pass** | `6584ms` |
| 10 | `TCond-019` | Negatif Checkout: HP dummy & QRIS disabled | Radio `QRIS` `disabled`; HP `081234567890` tampilkan `#phone-error-msg` | [TC-CHECKOUT-03.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-CHECKOUT-03.cy.js) | **Pass** | `5518ms` |
| 11 | `TC-E2E` | Checkout Pickup + `KOPI9HEMAT` -> Payment -> Tracking | Diskon `-Rp. 13.400`, Order `#KS9-708020`, terlacak `Awaiting Payment` | [TC-CHECKOUT-03.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-CHECKOUT-03.cy.js) | **Pass** | `14916ms` |
| 12 | `INC-MOD3-02` | Guard item `SOLD OUT` `Arum Lathi` saat `/checkout` | Seharusnya redirect aman `302` ke `/cart` (bukan HTTP 500) | [TC-DEFECT-04.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-DEFECT-04.cy.js) | **Fail** | `30s (spec)` |

**Ringkasan Eksekusi Penuh**: `01:32` (`92 detik`), **11/12 Pass**, **1/12 Fail (Defect Nyata Backend)**.

---

## 3. Analisis Kegagalan Autentik (Section 6)

- **Temuan Utama (`TC-DEFECT-04.cy.js`)**: Mengakses `GET /checkout` saat keranjang server berisi item `SOLD OUT` (`Arum Lathi`, `id=5`, `stock=0`) menyebabkan server Laravel mengembalikan **HTTP 500 Internal Server Error**.
- **Root Cause (`storage/logs/laravel.log` `[2026-12-10 21:36:48]`)**:
  `Symfony\Component\Routing\Exception\RouteNotFoundException: Route [cart] not defined.`
  Pada [OrderController.php](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/app/Http/Controllers/OrderController.php#L47-L51), blok guard memanggil `return redirect()->route('cart')`, padahal di [routes/web.php](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/routes/web.php#L24) rute `/cart` bernama `cart.index`.
- **Observasi Tambahan (Rate Limiter)**: Middleware `throttle:5,1` tanpa named limiter di [routes/web.php](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/routes/web.php#L35-L63) membagikan 1 bucket IP guest (`sha1('|127.0.0.1')` di Laravel `ThrottleRequests::resolveRequestSignature`) di seluruh endpoint `/register`, `/login`, `/api/validate-coupon`, dan `/order/process`.

---

## 4. Perintah Menjalankan Ulang dari Keadaan Bersih

```powershell
# 1. Reset cache & database SQLite terisolasi
$env:DB_CONNECTION='sqlite'
$env:DB_DATABASE='path\ke\database.sqlite'
$env:CACHE_STORE='file'
$env:SESSION_DRIVER='file'
$env:MAIL_MAILER='log'
$env:BITESHIP_MOCK='true'
php -d variables_order=EGPCS artisan cache:clear
php -d variables_order=EGPCS artisan migrate:fresh --seed --force

# 2. Jalankan server lokal di terminal terpisah (port 8000)
cd public
php -d variables_order=EGPCS -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php

# 3. Eksekusi seluruh suite Cypress headless beserta perekaman video
npx cypress run --config video=true
```
