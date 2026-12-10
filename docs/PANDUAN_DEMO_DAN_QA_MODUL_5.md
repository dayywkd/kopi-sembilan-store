# Panduan Demo Lab Session & Q&A Teknis — Modul 5 (Toko Kopi Sembilan)

Dokumen ini disusun khusus untuk pelaksanaan **Lab Session (Demo Modul 5)** sesuai Bagian B.1–B.4 pedoman resmi praktikum PKPL. Pada Lab Session **tidak dilakukan instalasi atau penulisan skrip dari nol**; fokusnya adalah mempresentasikan laporan akhir, memutar rekaman video eksekusi aktual, memetakan baris kode ke hasil uji, dan menjawab pertanyaan konseptual asisten lab.

---

## 1. Alur Presentasi Lab Session (~5–7 Menit)

### Langkah 1 — Pembukaan & Kesiapan Environment (Bagian 1 & 2 Laporan)
1. Buka dokumen laporan akhir ([Dokumen_Automated_Testing_Modul_5_Toko_Kopi_Sembilan.pdf](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/docs/Dokumen_Automated_Testing_Modul_5_Toko_Kopi_Sembilan.pdf)).
2. Jelaskan identitas SUT:
   - **Aplikasi Web**: *Toko Kopi Sembilan* (`http://127.0.0.1:8000`, Laravel 12 / PHP 8.2.20).
   - **Tool Wajib**: **Cypress v16.5.1** dengan `Node.js v24.20.0`, `npm 11.19.0`, browser headless **Electron 150** (dan **Edge 158.0.4370.61** terdeteksi).
   - **Isolasi Environment**: Menggunakan database SQLite terisolasi hasil `migrate:fresh --seed`, `MAIL_MAILER=log`, dan `BITESHIP_MOCK=true` agar setiap eksekusi berangkat dari keadaan bersih dan deterministik tanpa menyentuh DB MySQL pengembangan.
3. Tunjukkan **Gambar 2.1** (verifikasi versi & HTTP 200 seluruh endpoint inti).

### Langkah 2 — Walkthrough Kode Script & Traceability (Bagian 3 & 4 Laporan)
Jelaskan 4 file spec pada folder `cypress/e2e/` beserta keterkaitannya dengan Modul 2 (`TCond-*`) dan Modul 3 (`TC-BVA-*`, `INC-TKS-MOD3-02`):
1. [TC-AUTH-01.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-AUTH-01.cy.js) (4 skenario, **Pass `17s`**): Registrasi gagal (<8 karakter), Registrasi berhasil -> `/customer/dashboard`, Login gagal (password salah), Login valid `budi@gmail.com` -> Logout.
2. [TC-KATALOG-02.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-KATALOG-02.cy.js) (4 skenario, **Pass `17s`**): Search overlay `"Nayara"`, Search negatif `"KopiTidakAdaXYZ999"`, Filter Drawer `ESPRESSO` + `price_asc` + validasi tombol `Kalena SOLD OUT` `disabled`, dan detail varian `200gr` (`Rp. 134.000`) + `Add to Bag`.
3. [TC-CHECKOUT-03.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-CHECKOUT-03.cy.js) (3 skenario, **Pass `27s`**): Boundary Qty `0` -> reset `1`, Checkout negatif HP dummy `081234567890` + `QRIS` disabled, serta alur E2E lengkap (login -> `Nayara 200gr` -> `Pickup` -> kupon `KOPI9HEMAT` `-Rp. 13.400` -> Modal konfirmasi -> `/order/payment/{uuid}` -> Lacak `#KS9-*` di `/order/tracking`).
4. [TC-DEFECT-04.cy.js](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/cypress/e2e/TC-DEFECT-04.cy.js) (1 skenario, **Fail `30s` — Real Defect**): Pengujian batas backend guard saat sesi keranjang berisi produk `SOLD OUT` (`Arum Lathi`, `stock=0`) lalu mengunjungi `/checkout`.

### Langkah 3 — Putar Video Rekaman & Hubungkan Baris Kode ke Layar
Putar [DEMO_FULL_SUITE_MODUL_5_TOKO_KOPI_SEMBILAN.mp4](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/docs/evidence_modul_5/DEMO_FULL_SUITE_MODUL_5_TOKO_KOPI_SEMBILAN.mp4) (`01:34`):
- **Detik `00:00 – 00:18` (`TC-AUTH-01`)**: Perhatikan kotak merah `.bg-red-50` saat password `<8` atau login salah (assert teks validasi), berlanjut redirect ke `/customer/dashboard` saat kredensial benar.
- **Detik `00:18 – 00:35` (`TC-KATALOG-02`)**: Tunjukkan Search Overlay, Filter Drawer terbuka untuk kategori `ESPRESSO`, tombol `Kalena SOLD OUT` terverifikasi `be.disabled`, dan perubahan harga `#product-price-display` ke `134.000` saat varian `200gr` diklik.
- **Detik `00:35 – 01:02` (`TC-CHECKOUT-03`)**: Tunjukkan validasi input `#phone` menolak `081234567890`, kupon `KOPI9HEMAT` memanggil `POST /api/validate-coupon` dengan diskon `13.400`, modal `#checkout-summary-modal` muncul, halaman `/order/payment/{uuid}` menampilkan nomor pesanan `#KS9-708020`, lalu dilacak sukses di `/order/tracking`.
- **Detik `01:02 – 01:34` (`TC-DEFECT-04`)**: Tunjukkan tepat saat `POST /cart/sync` memasukkan `id: 5` (`Arum Lathi`) lalu `cy.visit('/checkout')` gagal dengan **`500: Internal Server Error`** (bukan redirect ke `/cart`).

### Langkah 4 — Penjelasan Bagian 6 (Analisis Kegagalan Nyata)
- Tegaskan bahwa status `Fail` pada `TC-DEFECT-04.cy.js` sengaja dipertahankan sebagai **bukti penemuan defect nyata** (bukan skrip rusak).
- Tunjukkan bukti log Laravel (`Route [cart] not defined`) vs `OrderController.php:48` (`redirect()->route('cart')`) yang seharusnya `route('cart.index')` sesuai `routes/web.php:24`.

---

## 2. Daftar Tanya Jawab (Q&A) Antisipasi Asisten Lab

### Q1: Kenapa tidak memakai Selenium/Playwright, dan kenapa tidak mengetes Flutter/Maestro?
**Jawab**: Proyek Toko Kopi Sembilan berbasis **aplikasi Web** (Laravel + Blade + JS). Sesuai matriks tool wajib Modul 5, proyek Web **wajib menggunakan Cypress**, sedangkan Maestro hanya diperuntukkan bagi aplikasi Mobile.

### Q2: Mengapa seluruh spec memakai `beforeEach(() => cy.viewport(1440, 900))` dan tidak memakai `cy.wait(3000)`?
**Jawab**:
- `cy.viewport(1440, 900)` memastikan layout responsif desktop konsisten di setiap test sehingga elemen desktop (seperti tombol search `#nav-menu-right` dan radio checkout) selalu berada pada breakpoint `lg` tanpa tersembunyi ke drawer mobile.
- `cy.wait(angka_ms)` dihindari (*anti-pattern blind wait*) karena lambat dan rapuh. Sebagai gantinya, script memakai **Cypress built-in command retry** serta network alias eksplisit (`cy.intercept('POST', '/cart/sync').as('syncCartApi')` lalu `cy.wait('@syncCartApi')` dan `cy.wait('@validateCoupon')`), sehingga Cypress lanjut tepat saat response HTTP 200 diterima dari backend.

### Q3: Jelaskan perbedaan skenario Positive vs Negative dalam suite Anda!
**Jawab**:
- **Positive cases**: Registrasi valid (`TC-AUTH-01` #2), Login `budi@gmail.com` & Logout (#4), Search `"Nayara"` (#5), Filter & pilih varian `200gr` (#7–#8), Increment qty `+` (#9), serta Checkout E2E sampai lacak order `#KS9-*` (#11).
- **Negative cases**: Registrasi password `< 8` karakter (#1), Login password salah (#3), Search `"KopiTidakAdaXYZ999"` mengembalikan 0 produk (#6), BVA Qty `0` di keranjang (#9), Nomor HP dummy `081234567890` & verifikasi radio `QRIS` `disabled` (#10).
- **Boundary/Defect Guard**: Mencoba `/checkout` saat keranjang menyimpan produk `SOLD OUT` (`Arum Lathi`) untuk memastikan server guard melakukan redirect aman alih-alih crash 500 (`TC-DEFECT-04`).

### Q4: Mengapa `TC-KATALOG-02` sempat dicek dengan endpoint `/cart/sync` bukan `/cart/items`?
**Jawab**: Setelah memeriksa `resources/views/layouts/app.blade.php` fungsi `saveCart()` (baris 510–546), tombol `#add-to-bag-btn` menyimpan item ke `localStorage` lalu mengirimkan `POST /cart/sync` (bukan `POST /cart/items`) ke backend Laravel. Menyelaraskan intercept ke `/cart/sync` memastikan tes menunggu sinkronisasi server yang sesungguhnya.

### Q5: Bagaimana mengatasi tabrakan `429 Too Many Requests` saat checkout pada suite terotomasi?
**Jawab**: Dari pengujian awal, kami menemukan bahwa rute `POST /register`, `/login`, `/api/validate-coupon`, dan `/order/process` menggunakan middleware `throttle:5,1` tanpa *named RateLimiter*, sehingga Laravel mem-hash kunci IP tunggal (`sha1('|127.0.0.1')`) bagi seluruh user *guest* dalam jendela 60 detik. Agar alur Checkout E2E tetap otentik dan terisolasi, test ke-3 di `TC-CHECKOUT-03` menjalankan alur sebagai **pelanggan login (`budi@gmail.com`)** (sehingga throttle ter-key pada `user_id = 2`) serta memicu validasi kupon dengan 1 event `change` bersih (menghindari 3x panggilan debounce duplikat).

### Q6: Mengapa `TC-DEFECT-04.cy.js` dibiarkan berstatus Fail dalam laporan, tidak diakali dengan `failOnStatusCode: false` atau dihapus?
**Jawab**: Sesuai pedoman Modul 5 Bagian 6 dan Rubrik Penilaian, tujuan automated testing adalah menangkap bug nyata, bukan memalsukan status hijau. Di `OrderController.php:48`, guard stok memang memanggil `redirect()->route('cart')` yang salah nama (seharusnya `'cart.index'`), sehingga menghasilkan **HTTP 500 `Route [cart] not defined`**. Jika kami memaksa `failOnStatusCode: false` atau menghapus spec-nya, suite gagal menjalankan perannya sebagai jaring pengaman regresi.

---

## 3. Checklist Pra-Demo Saat Asisten Meminta Pembuktian Cepat

- [ ] Siapkan video gabungan [DEMO_FULL_SUITE_MODUL_5_TOKO_KOPI_SEMBILAN.mp4](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/docs/evidence_modul_5/DEMO_FULL_SUITE_MODUL_5_TOKO_KOPI_SEMBILAN.mp4) dan PDF laporan terbuka berdampingan.
- [ ] Pastikan tab GitHub mengarah ke `https://github.com/dayywkd/kopi-sembilan-store/tree/testing` di folder `cypress/e2e/`.
- [ ] Siapkan file [OrderController.php](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/app/Http/Controllers/OrderController.php#L47-L51) dan [routes/web.php](file:///C:/Users/ASUS/Project%20E-Commerce%20Toko%20Kopi%209/routes/web.php#L24) di editor jika asisten bertanya letak pasti bug `TC-DEFECT-04`.
