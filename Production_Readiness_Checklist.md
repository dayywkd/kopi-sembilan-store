# Production Readiness Checklist & Roadmap (E-Commerce Web Application)

Document Version: 1.0  
Status: Draft / Under Review  
Target System: Laravel-based E-Commerce Platform  

---

## Executive Summary

Secara arsitektur dan alur bisnis dasar, platform e-commerce yang telah dibangun memiliki **fondasi yang solid**. Namun, untuk menyatakan sistem ini **100% Production Ready**, masih diperlukan beberapa peningkatan critical di sektor infrastruktur, keamanan, ketahanan data (resilience), serta keandalan operasional.

Dokumen ini berfungsi sebagai **Checklist & Standard Operating Procedure (SOP)** persiapan peluncuran (launching) menuju lingkungan produksi yang aman, stabil, dan scalable.

---

## 1. Minimal Launching Checklist (Must-Have Before Go-Live)

Sebelum mengalirkan *real traffic* dan transaksi keuangan, item-item di bawah ini **WAJIB** terpenuhi tanpa pengecualian:

- [ ] **Database Production Persisten**: Migrasi penuh dari SQLite ke PostgreSQL/MySQL.
- [ ] **Strategi Backup Otomatis**: Schedule backup harian DB + file storage, serta prosedur uji restore yang tervalidasi.
- [ ] **Konfigurasi Keamanan Dasar**: `APP_DEBUG=false`, wajib HTTPS / TLS certificate terpasang.
- [ ] **Manajemen Transisi Status (State Machine)**: Transisi status order yang lugas dan terlindungi dari manipulasi manual.
- [ ] **Audit Log & Traceability**: Setiap perubahan status transaksi mencatat *who, when, what, and why*.
- [ ] **Queue Worker Asinkron**: Email, WhatsApp/SMS notification, dan task berat di-process via queue worker yang monitored (Supervisor / Horizon).
- [ ] **Rate Limiting & Otorisasi Ketat**: Pembatasan request pada endpoint sensitif (Checkout, Login, Upload, Webhook) serta policy otorisasi per-user.
- [ ] **Integrasi Webhook / Fallback Manual**: Payment gateway & shipping tracking webhook tervalidasi via HMAC/Signature signature verification.
- [ ] **End-to-End Testing**: Pengujian komprehensif alur belanja dari katalog hingga order selesai.

---

## 2. Rincian Kategori Production Readiness

### 2.1. Data & Infrastruktur
- [ ] **Database Persisten & Production-Grade**:
  - Gunakan MySQL (8.0+) atau PostgreSQL (14+).
  - Terapkan Connection Pooling jika volume request tinggi.
- [ ] **Backup & Disaster Recovery**:
  - Backup database otomatis harian (snapshot / mysqldump terenkripsi).
  - Backup terisolasi ke Offsite / Object Storage (S3, Cloudflare R2, dsb.).
  - Pengujian rutin prosedur restore data minimal 1x sebulan.
- [ ] **Storage Media/Upload Persisten**:
  - Simpan asset upload (bukti bayar, avatar, foto produk) di Object Storage (AWS S3, DigitalOcean Spaces) atau Persistent Volume terdedikasi (bukan temporary container storage).
- [ ] **Isolasi Environment**:
  - Pemisahan lingkungan yang ketat: `Local` (Development), `Staging` (UAT/Testing), `Production`.
  - Staging environment disimulasikan mirip mungkin dengan skema Production.
- [ ] **Task Scheduler & Worker**:
  - Pastikan Laravel Cron (`php artisan schedule:run`) berjalan via system CRON server setiap menit.
  - Otomatisasi pembatalan pesanan kadaluarsa (*expired unpaid orders*).
  - Jalankan Queue Worker (`php artisan queue:work`) via Daemon Process Manager (Supervisor / Systemd / Laravel Horizon).

---

### 2.2. Keamanan (Security & Hardening)
- [ ] **Enkripsi & Konfigurasi Dasar**:
  - Wajib HTTPS (SSL/TLS Certificate via Let's Encrypt / Cloudflare).
  - Pastikan `APP_DEBUG=false` dan `APP_ENV=production`.
  - Semua credentials (API Keys, DB Passwords, Secret Tokens) disimpan eksklusif pada file `.env` di server production (tidak masuk Git repository).
- [ ] **Proteksi Form & Otorisasi**:
  - CSRF Protection aktif pada seluruh form web.
  - Terapkan Laravel Policies / Gate Otorisasi: Pembeli hanya bisa melihat dan mengelola order milik mereka sendiri.
- [ ] **Integrasi Webhook Aman**:
  - Validasi Signature / HMAC Hash pada setiap incoming webhook dari Payment Gateway dan Logistic Provider.
- [ ] **Rate Limiting**:
  - Batasi throttling request untuk endpoint kritis: Login (`5 req/min`), Checkout (`10 req/min`), Order Tracking (`20 req/min`), Upload Bukti Pembayaran (`5 req/min`), Kupon (`10 req/min`).
- [ ] **Proteksi Modul Admin**:
  - Kebijakan password kuat (minimal 12 karakter, kombinasi alfanumerik & simbol).
  - Implementasi Two-Factor Authentication (2FA) untuk akun administrator.
- [ ] **Keamanan File Upload**:
  - Restriksi MIME-type ketat (hanya `image/jpeg`, `image/png`, `application/pdf`).
  - Restriksi ukuran file maksimum (contoh: max 2MB).
  - Renama file upload secara acak (UUID/Hash) untuk mencegah overwrite dan path traversal.
  - Sanitasi file untuk mencegah executable script upload (PHP shell injection).

---

### 2.3. Alur Transaksi, Pembayaran & Pengiriman
- [ ] **Callback Pembayaran Otomatis**:
  - Relevansi status otomatis ter-update saat webhook diterima (Success, Failed, Expired).
  - Terapkan mekanisme Idempotency pada webhook agar pemrosesan ganda tidak menyebabkan duplikasi saldo/stok.
- [ ] **Tracking Pengiriman Otomatis / Polling**:
  - Webhook update status kurir atau scheduled background job untuk sync status pengiriman (Bisa menggunakan API RajaOngkir / Biteship / dll).
- [ ] **Audit Trail & History Status**:
  - Menyimpan riwayat perubahan status (`Pending` -> `Paid` -> `Processing` -> `Shipped` -> `Completed` / `Cancelled`).
  - Mencatat aktor pengubah (System Webhook, Admin ID, User ID) serta alasan perubahan (misal: "Dibatalkan sistem karena batas waktu habis").

---

### 2.4. Rencana Pengujian (Testing Matrix)
- [ ] **Test Checkout End-to-End**: Pengujian flow transaksi utuh dari add to cart hingga order selesai.
- [ ] **Test Race Condition Stok**: Memastikan stok barang tidak bernilai negatif (`stok < 0`) saat dibeli serentak oleh beberapa user.
- [ ] **Test Validasi Kupon**: Pengujian kupon kadaluarsa, batas penggunaan per-user, dan minimum transaksi.
- [ ] **Test State Transition Order**: Memastikan status order tidak bisa melompat secara ilegal (contoh: dari `Pending` langsung ke `Shipped` tanpa `Paid`).
- [ ] **Test Upload Bukti Bayar**: Pengujian upload file invalid/corrupt dan validasi batas ukuran file.
- [ ] **Test Operasional Admin**: Pengujian admin melakukan refund, pembatalan, dan input nomor resi.
- [ ] **Test Tracking Order**: Pengujian keakuratan respons data tracking pengiriman.
- [ ] **Test Isolasi Failures Queue**: Menguji kegagalan server SMTP/Email API tidak menyebabkan proses checkout HTTP user menjadi crash/error 500.

---

### 2.5. Monitoring, Logging & Observability
- [ ] **Error Tracking Tools**: Integrasi Sentry, Bugsnag, atau Flare untuk catch uncaught exceptions real-time.
- [ ] **Centralized & Searchable Logging**: Pengelolaan log aplikasi (`storage/logs`) dengan sistem rotate harian atau integrasi ke Log Viewer / Datadog / Papertrail.
- [ ] **Alerting System**: Notifikasi otomatis (via Slack / Telegram Bot / Email) jika terjadi lonjakan transaksi gagal atau payment callback error.
- [ ] **Server Uptime Monitoring**: Health check uptime website via UptimeRobot / Better Stack.
- [ ] **Resource Monitoring**: Alerting threshold penggunaan Disk Space, Memory, dan CPU Server (terutama jika Disk/DB mendekati kapasitas 90%).

---

### 2.6. Optimasi Performa (Performance Tuning)
- [ ] **Optimasi Asset & Gambar**:
  - Kompresi gambar produk secara otomatis saat upload (konversi ke format WebP).
  - Penggunaan CDN (Cloudflare) untuk static asset dan media.
- [ ] **Caching Application**:
  - Eksekusi caching pada production:
    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
    ```
- [ ] **Asset Compilation**: Build dan minify asset JS/CSS via Vite (`npm run build`).
- [ ] **Database Indexing**:
  - Memastikan index terpasang pada kolom yang sering di-query: `transaction_id`, `uuid`, `email`, `phone`, `status`, `created_at`.
- [ ] **Pagination Standard**: Gunakan pagination pada seluruh list view di Admin Panel maupun riwayat transaksi User.

---

### 2.7. Aspek Legal & Informasi Bisnis
- [ ] **Legal Document**: Halaman Syarat & Ketentuan (Terms of Service), Kebijakan Privasi (Privacy Policy), dan Kebijakan Pengembalian (Refund Policy) disesuaikan dengan skema bisnis nyata.
- [ ] **Email Transaksional Profesional**: Format HTML email invoice, konfirmasi pesanan, dan pembaruan resi yang rapi dan menggunakan domain resmi (`no-reply@domain.com`).
- [ ] **Dokumen Invoice / Bukti Bayar**: PDF Invoice yang downloadable dan sah secara format bisnis.
- [ ] **Pusat Bantuan (Customer Support)**: Kontak WhatsApp, Email Support, atau Helpdesk yang jelas dan mudah dijangkau oleh calon pembeli.

---

## 3. Lembar Persetujuan Review

| Peran | Nama / Unit | Status | Tanggal | Catatan / Masukan |
| :--- | :--- | :--- | :--- | :--- |
| **Developer / Engineer** | Uday Abdul Rozaq Wakid | Drafted | 9 Agustus 2026 | Dokumen disiapkan berdasarkan evaluasi sistem. |
| **Reviewer / Technical Lead** | Pending Review | Reviewing | - | - |

---
*Catatan: Silakan tinjau daftar di atas. Jika ada poin yang perlu ditambahkan, disesuaikan, atau dikurangi, sampaikan untuk pembaruan revisi berikutnya.*
