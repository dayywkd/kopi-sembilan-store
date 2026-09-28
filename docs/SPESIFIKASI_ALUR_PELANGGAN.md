# DOKUMEN SPESIFIKASI ALUR PELANGGAN & SISTEM
### Platform: E-Commerce Toko Kopi Sembilan (tokokopisembilan.com)

---

## 1. DAFTAR HALAMAN YANG DILIHAT PELANGGAN

### A. Halaman Utama / Beranda (`/`)
- **Navigasi Utama**: Logo toko, menu navigasi (Belanja/Shop, Tentang Kami/About, Wholesale/Grosir, Kontak), tombol alih bahasa (ID/EN), dan tombol keranjang belanja (*cart drawer*).
- **Hero Visual**: Video latar belakang proses penyangraian kopi (*roasting*), slogan toko, dan tombol ajakan belanja (*Call to Action*).
- **Katalog Produk Unggulan**: Kartu produk terlaris (*best seller*) dan produk pilihan musiman lengkap dengan foto kemasan, nama beans, varietas, level sangrai, dan harga.
- **Profil Roaster & Filosofi**: Foto owner/lead roaster (Muhammad Fahad), sertifikasi SCA CSP, prestasi kejuaraan roasting nasional, serta ringkasan perjalanan dari kedai gerobak 9 malam hingga roastery Kutorejo Tuban.
- **Nilai Unggulan (*Value Proposition*)**: Jaminan biji kopi specialty, standar sangrai SCA, fresh roasted weekly, dan layanan pengiriman ke seluruh Indonesia.
- **Footer**: Alamat fisik roastery di Kutorejo Tuban, jam operasional, link media sosial, kontak WhatsApp, dan informasi toko.

### B. Halaman Katalog Belanja / Shop (`/shop`)
- **Filter Produk**: Pemilahan berdasarkan kategori biji (Arabika, Robusta, House Blend), proses pasca-panen (Natural, Washed, Honey, Anaerobic), dan tingkat sangrai (*Roast Level*: Light, Medium, Dark).
- **Pencarian & Urutan (*Sorting*)**: Kolom pencarian kata kunci, pengurutan berdasarkan harga termurah, harga tertinggi, dan produk terbaru.
- **Katalog Produk**: Foto kemasan, label daerah asal (*single origin*), profil rasa (*sensory notes*), harga, serta indikator ketersediaan stok (*In Stock* atau *Habis/Out of Stock*).

### C. Halaman Detail Produk (`/shop/{slug}`)
- **Galeri Foto**: Foto produk kemasan dan biji kopi resolusi tinggi.
- **Spesifikasi Lengkap Kopi**: Asal daerah (*origin/region*), ketinggian tanam (*altitude*), varietas tanaman, metode proses, dan catatan rasa dominan (*tasting notes*).
- **Pilihan Varian Produk**:
  - Profil Gilingan (*Grind Size*): Biji Utuh (*Whole Bean*), Giling Kasar (*Coarse/Cold Brew/French Press*), Giling Medium (*V60/Filter*), atau Giling Halus (*Fine/Espresso/Tubruk*).
  - Ukuran Kemasan / Berat: 100g, 200g, 250g, 500g, 1000g.
- **Pengaturan Kuantitas (*Quantity*)**: Tombol tambah/kurang jumlah pesanan dengan pembatasan otomatis sesuai sisa stok.
- **Tombol Aksi**: Tombol "Tambah ke Keranjang" (*Add to Cart*) dan tombol "Beli Sekarang" (*Instant Checkout*).

### D. Keranjang Belanja (*Cart Drawer / Modal*)
- **Daftar Barang**: Foto produk, nama beans, pilihan profil gilingan, ukuran berat, harga satuan, dan subtotal per item.
- **Pengelolaan Item**: Tombol penyesuaian kuantitas barang (+ / -) serta tombol hapus barang dari keranjang.
- **Subtotal Belanja**: Total nilai produk sebelum penambahan ongkos kirim.
- **Tombol Lanjut**: Tombol menuju halaman checkout.

### E. Halaman Checkout (`/checkout`)
- **Identitas Pembeli & Kontak**: Nama lengkap pembeli, alamat email aktif (untuk pengiriman invoice digital), dan nomor telepon/WhatsApp aktif.
- **Metode Pengambilan / Pengiriman**:
  1. *Pengiriman Kurir Ekspedisi*:
     - Input alamat lengkap tujuan pengiriman.
     - Pilihan wilayah bertingkat: Provinsi, Kota/Kabupaten, Kecamatan, dan Kode Pos (terintegrasi API logistik).
     - Pilihan kurir pengiriman (JNE, SiCepat, J&T Express, dll) dengan opsi layanan (Reguler/Kargo/Ekspres) dan kalkulasi ongkos kirim otomatis secara real-time.
  2. *Ambil Langsung di Toko (Local Pickup)*:
     - Biaya ongkos kirim Rp 0.
     - Menampilkan alamat titik pengambilan (Roastery Kutorejo, Tuban).
- **Catatan Tambahan**: Kolom catatan opsional untuk instruksi pengiriman.
- **Pilihan Pembayaran**: Opsi pembayaran via QRIS atau Transfer Bank Manual (BCA / BRI).
- **Ringkasan Tagihan**: Rincian subtotal produk, biaya ongkir, potongan diskon/voucher (jika ada), dan total tagihan bersih.
- **Tombol Konfirmasi**: Tombol "Buat Pesanan & Bayar" yang menyimpan pesanan ke database, memotong stok, dan mengarahkan ke halaman pembayaran unik.

### F. Halaman Pembayaran (`/order/payment/{uuid}`)
- **Keamanan Rute**: Menggunakan token UUID acak yang aman dan tidak dapat ditebak.
- **Penghitung Waktu Mundur (*Countdown Timer*)**: Batas waktu pembayaran selama 60 menit (1 jam).
- **Tampilan Berdasarkan Metode Bayar**:
  - *Metode QRIS*: Menampilkan gambar barcode QRIS yang dapat di-scan oleh seluruh aplikasi perbankan digital dan e-Wallet, nominal tagihan tepat, serta tombol unduh kode QR.
  - *Metode Transfer Bank (BCA / BRI)*: Menampilkan nomor rekening tujuan, nama pemilik rekening, tombol salin nomor rekening, nominal transfer, serta formulir unggah bukti transfer (foto struk/screenshot mutasi).
- **Status Pembayaran**: Menampilkan status terkini (*Awaiting Payment*, *Awaiting Verification*, atau *Paid*).

### G. Halaman Pelacakan & Struk Pesanan (`/order/tracking/{uuid}`)
- **Perlindungan Privasi**: Dilengkapi meta tag `noindex, nofollow` dan aturan `robots.txt` agar nomor kontak, nama, dan alamat pembeli tidak terindeks oleh Google.
- **Linimasa Status 5 Tahap**:
  1. Menunggu Pembayaran (*Awaiting Payment*)
  2. Menunggu Verifikasi Pembayaran (*Awaiting Verification*)
  3. Sedang Dikemas oleh Roastery (*Packing*)
  4. Dalam Pengiriman Kurir (*Shipped*)
  5. Pesanan Selesai / Tiba (*Delivered*)
- **Riwayat Pelacakan Kurir Real-Time (Shopee Style)**:
  - Aktif otomatis jika pesanan dikirim via kurir dan nomor resi telah diinput oleh admin.
  - Menampilkan linimasa vertikal pemindaian barcode kurir (agen penyerahan, hub transit, proses dibawa kurir, hingga sampai di penerima).
  - Terdapat tombol salin nomor resi dan tombol "Perbarui Data" (*Refresh Tracking*) untuk penarikan data scan kurir terkini dari server ekspedisi.
- **Rincian Pesanan**: Daftar produk kopi yang dibeli, profil gilingan, alamat tujuan, kurir & nomor resi, serta rincian nominal pembayaran.
- **Unduh Dokumen**: Tombol cetak struk dan unduh file PDF Invoice resmi.

### H. Halaman Kisah Roastery / Tentang Kami (`/about`)
- Dokumentasi sejarah transisi kedai gerobak 9 malam hingga ruang sangrai profesional di Kutorejo Tuban.
- Standar kurasi dan sertifikasi sangrai Specialty Coffee Association (SCA).
- Galeri foto mesin sangrai Giesen, fasilitas cupping lab, dan sudut seduh.

---

## 2. ALUR PEMESANAN LANGKAH DEMI LANGKAH (USER JOURNEY)

1. **Eksplorasi & Pemilihan Produk**:
   Pelanggan membuka `tokokopisembilan.com` -> Masuk ke menu "Belanja" (Katalog Produk) -> Melihat deskripsi, proses, dan varietal kopi -> Klik salah satu produk untuk membuka Halaman Detail Produk.

2. **Kustomisasi Varian & Gilingan**:
   Di halaman detail produk, pelanggan memilih ukuran kemasan (misal 250 gram) -> Memilih profil gilingan kopi sesuai alat seduh yang dimiliki (misal: "Giling Medium untuk V60") -> Menentukan kuantitas pesanan -> Menekan tombol "Tambah ke Keranjang".

3. **Pemeriksaan Keranjang**:
   Panel keranjang samping (*Cart Drawer*) terbuka secara otomatis -> Pelanggan memeriksa kembali daftar belanjaan dan varian gilingan -> Menekan tombol "Lanjut ke Pembayaran" (*Checkout*).

4. **Pengisian Informasi Checkout**:
   Di halaman checkout, pelanggan mengisi form kontak (Nama lengkap, No. WhatsApp aktif, Alamat email) -> Memilih metode penerimaan:
   - Jika memilih **Kirim Kurir**: Memilih Provinsi, Kota, Kecamatan, memasukkan alamat lengkap rumah, lalu memilih kurir ekspedisi yang diinginkan (ongkir terhitung otomatis).
   - Jika memilih **Ambil di Toko**: Memilih opsi *Pickup* (ongkir otomatis Rp 0).

5. **Pemilihan Pembayaran & Konfirmasi Order**:
   Pelanggan memilih metode pembayaran (QRIS atau Transfer Bank) -> Menekan tombol "Buat Pesanan & Bayar" -> Sistem mencatat data pesanan, memotong kuota stok produk, membuat ID Pesanan unik (contoh: `#KS9-891707`), dan mengalihkan halaman ke Halaman Pembayaran Unik berbasis UUID.

6. **Penyelesaian Pembayaran**:
   Pelanggan berada di Halaman Pembayaran dengan batas waktu mundur 60 menit:
   - Jika memilih **QRIS**: Membuka m-Banking/e-Wallet di HP, melakukan scan gambar QRIS, dan membayar nominal tepat -> Sistem otomatis mendeteksi pelunasan dan mengubah status pesanan.
   - Jika memilih **Transfer Bank**: Mentransfer ke rekening BCA/BRI Toko Kopi Sembilan -> Mengunggah foto bukti transfer pada form di halaman tersebut -> Status pesanan berubah menjadi "Menunggu Verifikasi Pembayaran".

7. **Notifikasi Otomatis**:
   - Sistem secara otomatis mengirimkan email konfirmasi pesanan dan invoice digital ke email pembeli.
   - Sistem mengirimkan notifikasi rincian transaksi baru ke kontak WhatsApp/Telegram Owner Toko.

8. **Proses Penyiapan & Pengiriman**:
   Admin memverifikasi bukti bayar di panel admin (jika transfer manual) -> Status diubah menjadi "Sedang Dikemas" (*Packing*) -> Biji kopi disangrai fresh dan dikemas -> Admin menyerahkan paket ke kurir, menginput nomor resi pengiriman, dan mengubah status menjadi "Dikirim" (*Shipped*).

9. **Pelacakan Perjalanan Paket**:
   Pelanggan membuka tautan pelacakan pesanan (`/order/tracking/{uuid}`) -> Memantau pergerakan fisik paket yang terhubung langsung dengan server pelacakan kurir secara real-time hingga barang diterima di alamat tujuan.

---

## 3. METODE PEMBAYARAN YANG TERSEDIA

1. **QRIS (Quick Response Code Indonesian Standard)**:
   - Mendukung pembayaran dari seluruh aplikasi perbankan digital di Indonesia (BCA Mobile, Livin by Mandiri, BRImo, BNI Mobile, CIMB, dll).
   - Mendukung seluruh dompet digital (*e-Wallet*: GoPay, OVO, Dana, ShopeePay, LinkAja).
   - Bersifat instan dan tanpa biaya administrasi tambahan bagi pembeli.

2. **Transfer Bank Manual - Rekening BCA**:
   - Pengiriman dana langsung ke nomor rekening Bank Central Asia (BCA) resmi Toko Kopi Sembilan.
   - Pelanggan mengunggah foto struk/screenshot bukti transfer di halaman pembayaran untuk diverifikasi admin toko.

3. **Transfer Bank Manual - Rekening BRI**:
   - Pengiriman dana langsung ke nomor rekening Bank Rakyat Indonesia (BRI) resmi Toko Kopi Sembilan.
   - Pelanggan mengunggah bukti bayar di halaman pembayaran untuk diverifikasi admin toko.

---

## 4. ATURAN BISNIS & BATASAN SISTEM (BUSINESS RULES)

1. **Batas Waktu Pembayaran (*Payment Expiry*)**:
   - Setiap pesanan yang dibuat memiliki batas waktu pembayaran selama **60 menit (1 jam)**.
   - Halaman pembayaran menampilkan *countdown timer* secara real-time.
   - Jika waktu pembayaran habis dan pesanan belum dibayar, halaman pembayaran di website otomatis kedaluwarsa/ditutup demi menjaga alokasi stok biji kopi segar.

2. **Manajemen Stok Real-Time**:
   - Jumlah stok produk terikat di database.
   - Jika stok suatu produk mencapai angka 0 (*Out of Stock*), tombol pemesanan produk tersebut otomatis dinonaktifkan (*disabled*) dan menampilkan label "Stok Habis" sehingga pelanggan tidak dapat melakukan *over-ordering*.

3. **Kewajiban Pemilihan Profil Gilingan (*Grind Size*)**:
   - Setiap produk biji kopi specialty mewajibkan pembeli memilih varian gilingan sebelum tombol tambah keranjang dapat diklik untuk mencegah kesalahan pengiriman antara biji utuh (*whole bean*) dan bubuk kopi.

4. **Validasi Ongkos Kirim & Pengiriman**:
   - Ongkos kirim kurir dihitung berdasarkan bobot total kemasan (berat kotor/gramasi) dan jarak kecamatan tujuan menggunakan integrasi logistik Biteship.
   - Opsi *Local Pickup* (Ambil di Toko) hanya mengizinkan pengambilan fisik di outlet Toko Kopi Sembilan Kutorejo, Tuban tanpa pungutan ongkos kirim.

5. **Keamanan & Privasi Data Transaksi Pelanggan**:
   - Seluruh rute transaksi pelanggan menggunakan pengidentifikasi unik berbasis string UUID acak versi 4 (contoh: `737c06ff-1ab5-446b-af5b-ba9eee032e6c`), bukan format angka berurutan (seperti `id=1, 2, 3`), untuk mencegah pihak luar menebak data pesanan orang lain.
   - Halaman struk/pelacakan pesanan secara tegas diblokir dari mesin pencari melalui berkas `robots.txt` dan instruksi `<meta name="robots" content="noindex, nofollow">` sehingga data pribadi, nomor HP, dan alamat pelanggan terjamin aman dari publikasi Google.

6. **Wewenang Pengubahan Status Pesanan**:
   - Hak untuk menyatakan pesanan telah selesai (*Delivered / Selesai*) dikendalikan penuh oleh Admin Toko melalui Admin Panel guna memastikan verifikasi fisik barang telah benar-benar diterima oleh pelanggan atau data kurir telah menunjukkan status pengantaran berhasil.
