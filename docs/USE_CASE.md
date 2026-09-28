# USE CASE DIAGRAM & USE CASE DESCRIPTION (REVISI LENGKAP v1.1)
Platform E-Commerce Toko Kopi Sembilan (tokokopisembilan.com)

| Atribut Dokumen | Keterangan |
| :--- | :--- |
| **Nama Sistem** | Toko Kopi Sembilan (tokokopisembilan.com) |
| **Aktor yang Dibahas** | Pelanggan (*Customer & Guest*) |
| **Versi Dokumen** | 1.1 — Use Case Diagram & Use Case Description Terverifikasi |
| **Tanggal Pembaruan** | 28 September 2026 |

---

## 1. Pendahuluan
**tokokopisembilan.com** adalah platform *e-commerce specialty coffee* untuk pemesanan biji kopi sangrai segar (*freshly roasted beans*) Toko Kopi Sembilan, roastery di Kutorejo, Tuban. Sistem ini melayani transaksi daring mulai dari penelusuran katalog, kustomisasi varian (ukuran kemasan & profil gilingan), keranjang belanja, checkout ekspedisi (integrasi Biteship) maupun ambil di toko (*local pickup*), pembayaran QRIS & transfer bank (BCA/BRI), hingga pelacakan paket secara *real-time*.

### 1.1 Ruang Lingkup Dokumen
Dokumen ini memuat Use Case Diagram dan Use Case Description khusus untuk aktor **Pelanggan** (baik pengguna terdaftar maupun pengunjung tamu/*guest*). Ruang lingkup mencakup **11 use case utama**:
- **4 Fitur Autentikasi & Akun**: Registrasi Akun (UC-01), Login (UC-02), Lupa Password (UC-03), dan Logout (UC-11).
- **7 Fitur Transaksi & Belanja**: Menelusuri Katalog (UC-04), Menambah ke Keranjang (UC-05), Mengelola Keranjang (UC-06), Checkout Pesanan (UC-07), Melakukan Pembayaran (UC-08), Mengunggah Bukti Transfer (UC-09), dan Melacak Pesanan (UC-10).

Fitur *back-office* admin (verifikasi manual, pengemasan, input resi pengiriman, dan manajemen stok) berada di luar cakupan dokumen ini.

### 1.2 Aktor
- **Pelanggan (*Customer / Guest*)**: Pengguna yang mengakses website untuk menelusuri katalog, melakukan pemesanan biji kopi, melakukan pembayaran, memantau pengiriman barang, serta mengelola akun/profil pengiriman miliknya.

---

## 2. Use Case Diagram

```mermaid
graph LR
    subgraph Sistem tokokopisembilan.com
        UC01["UC-01 Registrasi Akun"]
        UC02["UC-02 Login"]
        UC03["UC-03 Lupa Password"]
        UC11["UC-11 Logout"]
        UC04["UC-04 Menelusuri Katalog Produk"]
        UC05["UC-05 Menambah Produk ke Keranjang"]
        UC06["UC-06 Mengelola Keranjang"]
        UC07["UC-07 Checkout Pesanan"]
        UC08["UC-08 Melakukan Pembayaran"]
        UC09["UC-09 Mengunggah Bukti Transfer"]
        UC10["UC-10 Melacak Pesanan"]
    end

    Pelanggan((Pelanggan))

    Pelanggan --- UC01
    Pelanggan --- UC02
    Pelanggan --- UC11
    Pelanggan --- UC04
    Pelanggan --- UC05
    Pelanggan --- UC06
    Pelanggan --- UC07
    Pelanggan --- UC08
    Pelanggan --- UC10

    UC03 -. "<<extend>>" .-> UC02
    UC09 -. "<<extend>>" .-> UC08
```

> **Keterangan Relasi Diagram:**
> 1. **Garis lurus (Asosiasi)**: Menghubungkan aktor Pelanggan langsung dengan base use case yang dapat diakses secara mandiri.
> 2. **Garis putus-putus berlabel `<<extend>>`**:
>    - **UC-03 (Lupa Password) memperluas UC-02 (Login)**: Dijalankan jika pelanggan mengalami kendala lupa kata sandi saat berada di antarmuka login.
>    - **UC-09 (Mengunggah Bukti Transfer) memperluas UC-08 (Melakukan Pembayaran)**: Dijalankan secara kondisional hanya jika pelanggan memilih metode pembayaran via transfer bank manual (BCA/BRI).

---

## 3. Ringkasan Daftar Use Case

| ID | Nama Use Case | Deskripsi Singkat | Relasi |
| :--- | :--- | :--- | :--- |
| **UC-01** | Registrasi Akun | Pelanggan baru mendaftarkan akun (Nama Depan, Nama Belakang, Email, Password). | - |
| **UC-02** | Login | Pelanggan masuk ke akun menggunakan email & password, dengan opsi *Keep me logged in*. | Di-extend oleh UC-03 |
| **UC-03** | Lupa Password | Pelanggan meminta tautan atur ulang (*reset*) kata sandi melalui surel. | Meng-extend UC-02 |
| **UC-04** | Menelusuri Katalog Produk | Pelanggan mencari, memfilter (kategori beans, profil sangrai), dan mengurutkan produk di halaman Shop. | - |
| **UC-05** | Menambah Produk ke Keranjang | Pelanggan menentukan ukuran kemasan dan profil gilingan (*grind size*), lalu memasukkan ke tas belanja atau memilih opsi *Beli Sekarang*. | - |
| **UC-06** | Mengelola Keranjang | Pelanggan memeriksa daftar belanja di *Cart Drawer*, mengubah kuantitas (+/-), atau menghapus item. | - |
| **UC-07** | Checkout Pesanan | Pelanggan (tamu atau terdaftar) mengisi data kontak, memilih metode penerimaan (Kurir/Ambil di Toko), memilih metode bayar, dan membuat pesanan. | - |
| **UC-08** | Melakukan Pembayaran | Pelanggan membayar tagihan dalam jendela waktu 60 menit melalui QRIS otomatis atau transfer bank manual. | Di-extend oleh UC-09 |
| **UC-09** | Mengunggah Bukti Transfer | Pelanggan yang memilih transfer bank mengunggah struk/bukti bayar untuk verifikasi admin. | Meng-extend UC-08 |
| **UC-10** | Melacak Pesanan | Pelanggan memantau linimasa status 5-tahap, live tracking ekspedisi, serta mengunduh/mencetak invoice digital. | - |
| **UC-11** | Logout (Keluar Akun) | Pelanggan mengakhiri sesi login yang aktif di sistem. | - |

---

## 4. Use Case Description (Deskripsi Rinci)

### 4.1 UC-01: Registrasi Akun
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-01 |
| **Nama Use Case** | Registrasi Akun |
| **Aktor** | Pelanggan (*Guest*) |
| **Deskripsi** | Pelanggan baru membuat akun di tokokopisembilan.com dengan mengisi nama lengkap, email, dan password. |
| **Prasyarat** | Pelanggan belum login dan berada pada halaman pendaftaran (`/register`). |
| **Pascakondisi** | Akun baru tersimpan di database dengan role *customer* dan pelanggan dapat melakukan login. |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Membuka halaman pendaftaran (*Sign up* / Register). | Menampilkan formulir pendaftaran (Nama Lengkap/Depan & Belakang, Email, Password, Konfirmasi Password). |
| 2 | Mengisi seluruh kolom data yang diwajibkan lalu menekan tombol "Create Account" / "Daftar". | Memvalidasi integritas data dan memastikan alamat email belum pernah terdaftar sebelumnya. |
| 3 | - | Menyimpan kredensial akun baru ke basis data dan menampilkan pesan sukses bahwa akun berhasil dibuat. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Mengisi email yang sudah terdaftar**: Sistem menolak pendaftaran dan menampilkan pesan peringatan bahwa email sudah digunakan.
- **A2. Mengisi form dengan format salah / kolom kosong**: Sistem menampilkan pesan validasi spesifik pada kolom yang bermasalah; akun tidak dibuat.
- **A3. Memilih tautan "Login Here"**: Sistem mengalihkan tampilan ke halaman Log in (`/login`).

---

### 4.2 UC-02: Login
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-02 |
| **Nama Use Case** | Login |
| **Aktor** | Pelanggan (*Customer*) |
| **Deskripsi** | Pelanggan masuk ke akun pribadinya menggunakan email dan password, dengan opsi *Keep me logged in*. |
| **Relasi** | Di-extend oleh UC-03 (*Lupa Password*) |
| **Prasyarat** | Pelanggan sudah memiliki akun terdaftar dan berada di halaman Login (`/login`). |
| **Pascakondisi** | Sesi login aktif terbuka dan pelanggan diarahkan ke *Customer Dashboard* (`/customer/dashboard`) atau halaman tujuan sebelumnya. |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Membuka halaman Login (`/login`). | Menampilkan formulir login (Email, Password, centang *Remember Me / Keep me logged in*). |
| 2 | Memasukkan Email dan Password yang benar, mencentang opsi (opsional), lalu menekan tombol "Log In". | Memverifikasi kredensial akun pada database. |
| 3 | - | Membuka sesi autentikasi pengguna dan mengarahkan ke dashboard pelanggan (`/customer/dashboard`) atau redirect URL yang dituju. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Email atau password salah**: Sistem menolak autentikasi dan menampilkan notifikasi kesalahan kredensial.
- **A2. Kolom input kosong**: Sistem menampilkan peringatan validasi form wajib diisi.
- **A3. Menekan tautan "Forgotten password?"**: Sistem mengalihkan pengguna ke use case **UC-03 (Lupa Password)**.
- **A4. Menekan tautan "Create account"**: Sistem mengalihkan pengguna ke use case **UC-01 (Registrasi Akun)**.

---

### 4.3 UC-03: Lupa Password
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-03 |
| **Nama Use Case** | Lupa Password |
| **Aktor** | Pelanggan |
| **Deskripsi** | Pelanggan yang lupa kata sandi meminta tautan reset sandi melalui surel untuk membuat password baru. |
| **Relasi** | Meng-extend UC-02 (`<<extend>>`) |
| **Prasyarat** | Pelanggan telah memiliki akun terdaftar dan menekan "Forgotten password?" pada halaman login. |
| **Pascakondisi** | Password akun berhasil diperbarui dan dapat langsung digunakan untuk login kembali. |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Menekan tautan "Forgotten password?" pada halaman Login. | Menampilkan formulir Lupa Password (`/forgot-password`). |
| 2 | Memasukkan alamat email terdaftar lalu menekan "Send Reset Link". | Memvalidasi keberadaan email dan mengirim tautan reset bertoken aman ke kotak masuk email pelanggan. |
| 3 | Membuka tautan reset dari email dan menginput kata sandi baru pada formulir reset (`/reset-password/{token}`). | Mengenkripsi password baru, menyimpannya ke database, membatalkan token lama, dan menampilkan konfirmasi bahwa sandi berhasil diperbarui. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Memasukkan email yang tidak terdaftar**: Sistem menampilkan pesan bahwa tautan telah diproses (tanpa membocorkan eksistensi data demi keamanan).
- **A2. Format email tidak valid atau kosong**: Sistem meminta pelanggan memasukkan format email yang benar.
- **A3. Tautan token telah kedaluwarsa atau sudah pernah dipakai**: Sistem menolak akses dan meminta pelanggan mengajukan permohonan reset ulang.
- **A4. Menekan tombol "Back to Login"**: Mengembalikan tampilan ke halaman Login (`/login`).

---

### 4.4 UC-04: Menelusuri Katalog Produk
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-04 |
| **Nama Use Case** | Menelusuri Katalog Produk |
| **Aktor** | Pelanggan (*Customer / Guest*) |
| **Deskripsi** | Pelanggan menjelajahi daftar biji kopi di halaman Shop, mencari dengan kata kunci, memfilter kategori, dan mengurutkan harga/terbaru. |
| **Prasyarat** | Pelanggan membuka website tokokopisembilan.com. |
| **Pascakondisi** | Daftar produk yang sesuai dengan kriteria pencarian dan filter pelanggan berhasil ditampilkan. |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Membuka menu navigasi "Belanja / Shop" (`/shop`). | Menampilkan grid kartu produk kopi (foto kemasan, nama beans, proses, rasa dominan, harga mulai dari, label stok). |
| 2 | Memilih filter kategori (Arabika/Robusta), metode pasca-panen, tingkat sangrai, atau mengetik kata kunci pencarian. | Menyaring dan menampilkan produk yang cocok secara dinamis. |
| 3 | Mengklik salah satu kartu produk yang diinginkan. | Mengarahkan pelanggan ke Halaman Detail Produk (`/product/{slug}`). |

**Alur Alternatif (Alternative Flow)**:
- **A1. Produk dengan stok habis (SOLD OUT)**: Menampilkan badge visual "Stok Habis" dan menonaktifkan interaksi pemesanan.
- **A2. Hasil pencarian/filter tidak ditemukan**: Sistem menampilkan pesan informatif bahwa tidak ada produk yang cocok dengan kata kunci tersebut.

---

### 4.5 UC-05: Menambah Produk ke Keranjang
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-05 |
| **Nama Use Case** | Menambah Produk ke Keranjang |
| **Aktor** | Pelanggan (*Customer / Guest*) |
| **Deskripsi** | Pelanggan memilih varian ukuran gramasi, profil gilingan kopi (*grind size*), mengatur jumlah pesanan, dan menambahkannya ke tas belanja. |
| **Prasyarat** | Pelanggan berada di Halaman Detail Produk (`/product/{slug}`) dan kuota stok produk tersedia (> 0). |
| **Pascakondisi** | Produk beserta parameter varian yang dipilih tersimpan di *cart drawer* / *local storage* dan subtotal belanja diperbarui. |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Memilih opsi ukuran kemasan (misal: 200g / 250g / 500g / 1kg) dan profil gilingan kopi (Biji Utuh / Halus / Medium / Kasar). | Memperbarui tampilan harga sesuai ukuran dan mengaktifkan tombol pemesanan setelah gilingan dipilih. |
| 2 | Menentukan kuantitas pesanan menggunakan tombol penambah/pengurang (+/-). | Membatasi angka kuantitas agar tidak melebihi sisa kuota stok gudang yang tersedia. |
| 3 | Menekan tombol "Tambah ke Keranjang" (*Add to Cart*). | Menyimpan item ke keranjang dan membuka panel samping *Cart Drawer* secara otomatis. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Belum memilih profil gilingan (*Grind Size*)**: Tombol "Tambah ke Keranjang" tetap tidak dapat diklik (*disabled*) guna mencegah salah sangrai/giling.
- **A2. Stok produk habis (Stok = 0)**: Tombol pemesanan dinonaktifkan dengan tulisan "Stok Habis".
- **A3. Pelanggan memilih tombol "Beli Sekarang" (*Instant Checkout*)**: Sistem menyimpan item yang dipilih dan langsung mengalihkan pelanggan ke halaman Checkout (**UC-07**).

---

### 4.6 UC-06: Mengelola Keranjang
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-06 |
| **Nama Use Case** | Mengelola Keranjang |
| **Aktor** | Pelanggan (*Customer / Guest*) |
| **Deskripsi** | Pelanggan meninjau isi tas belanja di *Cart Drawer*, memperbarui jumlah pesanan (+/-), menghapus item, atau melanjutkan ke transaksi. |
| **Prasyarat** | Keranjang belanja berisi minimal satu item produk. |
| **Pascakondisi** | Kuantitas item dan nilai subtotal belanja disesuaikan dengan perubahan terbaru. |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Membuka panel *Cart Drawer* melalui ikon tas belanja di navigasi atas. | Menampilkan daftar produk (foto, nama beans, varian gilingan, gramasi, harga satuan, dan subtotal per item). |
| 2 | Menekan tombol (+) atau (-) untuk mengubah jumlah, atau menekan ikon tong sampah untuk menghapus item. | Menghitung ulang subtotal belanjaan secara instan dan memperbarui penyimpanan keranjang. |
| 3 | Menekan tombol "Lanjut ke Pembayaran" (*Checkout*). | Mengarahkan browser ke Halaman Checkout (**UC-07**). |

**Alur Alternatif (Alternative Flow)**:
- **A1. Menambah kuantitas melebihi sisa stok**: Sistem membatasi jumlah pada batas maksimal stok tersedia dan menampilkan pesan peringatan.
- **A2. Menghapus seluruh item di keranjang**: Sistem menampilkan tampilan keranjang kosong (*Empty State*) dan menonaktifkan tombol checkout.

---

### 4.7 UC-07: Checkout Pesanan
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-07 |
| **Nama Use Case** | Checkout Pesanan |
| **Aktor** | Pelanggan (*Customer / Guest*) |
| **Deskripsi** | Pelanggan mengisi identitas pemesan, memilih metode penerimaan (Kirim Ekspedisi atau Ambil di Toko), memilih cara bayar (QRIS/Transfer), dan mengonfirmasi pesanan. |
| **Prasyarat** | Keranjang belanja terisi minimal 1 item dan pelanggan membuka halaman Checkout (`/checkout`). |
| **Pascakondisi** | Pesanan resmi tercatat di database, kuota stok produk terpotong, ID pesanan terbit, dan diarahkan ke Halaman Pembayaran (`/order/payment/{uuid}`). |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Mengisi data kontak (Nama Depan, Nama Belakang, Email, Nomor WhatsApp aktif). *(Jika pelanggan dalam status login, data ini terisi otomatis)*. | Memvalidasi format data dan menampilkan opsi metode penerimaan pesanan. |
| 2 | Memilih metode pengiriman **"Kirim via Kurir"**, mengetik alamat rumah, mencari wilayah (Kecamatan/Kota via Biteship), dan memilih opsi kurir ekspedisi. | Menghitung tarif ongkos kirim secara *real-time* dan menambahkannya ke ringkasan tagihan. |
| 3 | Memilih metode pembayaran (**QRIS** atau **Transfer Bank BCA / BRI**) dan memasukkan catatan pesanan khusus (opsional). | Menampilkan rincian ringkasan tagihan akhir (Subtotal Belanja + Ongkos Kirim = Total Pembayaran). |
| 4 | Memeriksa ringkasan dan menekan tombol **"Buat Pesanan & Bayar"**. | Menjalankan transaksi basis data: menyimpan pesanan, memotong stok produk secara aman, membuat kode transaksi unik, dan mengarahkan ke `/order/payment/{uuid}`. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Memilih metode "Ambil Langsung di Toko (Local Pickup)"**:
  - Sistem menetapkan ongkos kirim menjadi **Rp 0** dan menampilkan alamat titik ambil (Roastery Kutorejo, Tuban).
- **A2. Data kontak atau alamat tujuan belum lengkap**:
  - Sistem menolak pembuatan pesanan, menandai kolom yang belum diisi dengan warna merah, dan menampilkan instruksi perbaikan.
- **A3. Menggunakan Voucher / Kode Kupon (jika ada)**:
  - Pelanggan memasukkan kode promo -> sistem memvalidasi melalui `/api/validate-coupon`; jika sah, potongan diskon langsung mengurangi total tagihan.

---

### 4.8 UC-08: Melakukan Pembayaran
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-08 |
| **Nama Use Case** | Melakukan Pembayaran |
| **Aktor** | Pelanggan |
| **Deskripsi** | Pelanggan menyelesaikan kewajiban pembayaran pesanan dalam batas waktu 60 menit melalui QRIS otomatis atau transfer bank manual. |
| **Relasi** | Di-extend oleh UC-09 (*Mengunggah Bukti Transfer*) |
| **Prasyarat** | Pesanan berhasil dibuat dan pelanggan berada di Halaman Pembayaran (`/order/payment/{uuid}`) sebelum timer habis. |
| **Pascakondisi** | Status pesanan diperbarui menjadi **Paid** (pada QRIS) atau **Menunggu Verifikasi Pembayaran** (pada Transfer Bank). |

**Alur Normal (Basic Flow - Jalur QRIS)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Membuka Halaman Pembayaran unik pesanan (`/order/payment/{uuid}`). | Menampilkan *countdown timer* mundur 60 menit, kode transaksi, total tagihan pas, dan gambar barcode QRIS. |
| 2 | Memindai kode QRIS menggunakan m-Banking atau aplikasi e-Wallet, lalu menyelesaikan transaksi sebesar nominal pas. | Mendeteksi notifikasi pelunasan secara otomatis, mengubah status pesanan menjadi **Paid (Lunas)**, serta mengirim email konfirmasi & invoice resmi. |
| 3 | Menekan tombol "Cek Status" atau halaman berpindah otomatis. | Mengarahkan pelanggan ke Halaman Pelacakan Pesanan (**UC-10**). |

**Alur Alternatif (Alternative Flow)**:
- **A1. Memilih metode Transfer Bank Manual (BCA/BRI)**:
  - Sistem menampilkan nomor rekening dan instruksi pembayaran; alur diperluas dengan mengeksekusi **UC-09 (Mengunggah Bukti Transfer)**.
- **A2. Pembayaran tidak diselesaikan hingga 60 menit berlalu (*Expired*)**:
  - Sistem secara otomatis menutup jendela pembayaran, menandai pesanan kedaluwarsa/batal, dan **mengembalikan alokasi kuota stok produk yang sebelumnya dipotong kembali ke inventaris toko**.

---

### 4.9 UC-09: Mengunggah Bukti Transfer
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-09 |
| **Nama Use Case** | Mengunggah Bukti Transfer |
| **Aktor** | Pelanggan |
| **Deskripsi** | Pelanggan yang memilih pembayaran transfer manual mengunggah berkas foto/tangkapan layar (*screenshot*) bukti transfer untuk divalidasi admin. |
| **Relasi** | Meng-extend UC-08 (`<<extend>>`) |
| **Prasyarat** | Metode bayar transfer bank dipilih, pelanggan telah mentransfer dana, dan batas waktu 60 menit belum kedaluwarsa. |
| **Pascakondisi** | Berkas bukti transfer tersimpan di *storage* sistem dan status pesanan berubah menjadi **Menunggu Verifikasi Pembayaran** (*Awaiting Verification*). |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Membuka rincian instruksi transfer bank pada halaman pembayaran. | Menampilkan nama bank (BCA/BRI), nomor rekening resmi, nama pemilik rekening, nominal tepat, tombol salin nomor rekening, dan area formulir unggah bukti bayar. |
| 2 | Melakukan transfer sesuai nominal melalui ATM/m-Banking, lalu memilih berkas foto/screenshot bukti dan menekan tombol "Unggah Bukti Pembayaran". | Memvalidasi tipe berkas (gambar/PDF) dan ukuran berkas; menyimpan dokumen ke penyimpanan sistem secara aman. |
| 3 | - | Memperbarui status pesanan menjadi **"Menunggu Verifikasi Pembayaran"** dan menampilkan pesan bahwa bukti berhasil dikirim ke admin toko. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Format berkas tidak didukung atau ukuran melebihi batas**: Sistem menolak berkas dan menampilkan instruksi untuk mengunggah format gambar valid (JPG/PNG).
- **A2. Mengunggah bukti setelah timer 60 menit habis**: Sistem menolak unggahan karena sesi transaksi telah kedaluwarsa.

---

### 4.10 UC-10: Melacak Pesanan
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-10 |
| **Nama Use Case** | Melacak Pesanan |
| **Aktor** | Pelanggan (*Customer / Guest*) |
| **Deskripsi** | Pelanggan memantau tahapan status pengerjaan pesanan kopi, mengecek *live tracking* kurir ekspedisi, serta mengunduh berkas invoice PDF resmi. |
| **Prasyarat** | Pesanan telah terbit di sistem dan pelanggan memiliki tautan pelacakan (`/order/tracking/{uuid}`) atau mengakses via akun. |
| **Pascakondisi** | Informasi status mutakhir pesanan, histori kurir ekspedisi, dan dokumen invoice berhasil diperoleh pelanggan. |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Mengakses tautan pelacakan pesanan (`/order/tracking/{uuid}`) dari email/WhatsApp atau via tombol "Lacak" di dashboard. | Menampilkan kartu status, linimasa progres 5 tahap (*Awaiting Payment, Awaiting Verification, Packing, Shipped, Delivered*), dan detail barang. |
| 2 | Menekan tombol "Perbarui Data / Refresh Tracking" *(aktif jika dikirim kurir dan resi telah diinput admin)*. | Mengambil data riwayat pemindaian kurir ekspedisi terkini via API dan menampilkan perjalanan paket (agen, gudang sortir, kurir pengantar). |
| 3 | Menekan tombol "Unduh Invoice PDF" atau "Cetak Struk". | Menghasilkan dokumen invoice resmi berformat PDF yang dapat dicetak atau disimpan. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Membuka pelacakan sebelum nomor resi diinput oleh admin roastery**: Sistem menampilkan linimasa status internal toko (*misal: Sedang Dikemas*); tabel riwayat kurir belum ditampilkan.
- **A2. Pelanggan membuka tautan dengan kode UUID acak yang tidak valid**: Sistem menampilkan halaman error 404 / informasi bahwa pesanan tidak ditemukan.
- **A3. Mengakses pelacakan melalui Akun Pelanggan (*Customer Dashboard*)**:
  - Pelanggan yang telah login membuka menu "Riwayat Pesanan" di `/customer/dashboard`.
  - Sistem menampilkan seluruh daftar belanjaan masa lalu beserta statusnya; pelanggan cukup mengklik tombol "Lacak" atau "Bayar" pada baris pesanan terkait.

---

### 4.11 UC-11: Logout (Keluar Akun)
| Atribut | Keterangan |
| :--- | :--- |
| **ID Use Case** | UC-11 |
| **Nama Use Case** | Logout (Keluar Akun) |
| **Aktor** | Pelanggan (*Customer*) |
| **Deskripsi** | Pelanggan mengakhiri sesi autentikasi akun yang sedang aktif untuk menjaga keamanan akun. |
| **Prasyarat** | Pelanggan dalam status telah login (*authenticated*). |
| **Pascakondisi** | Sesi login dihentikan, token otorisasi/cookies dihapus, dan status pengguna kembali menjadi pengunjung umum (*guest*). |

**Alur Normal (Basic Flow)**:
| No | Aksi Aktor | Reaksi Sistem |
| :--- | :--- | :--- |
| 1 | Berada pada halaman dashboard akun (`/customer/dashboard`) atau menu profil di navbar, lalu menekan tombol **"LOGOUT"**. | Mengirimkan permintaan pemutusan sesi (`POST /logout`) dengan proteksi token CSRF. |
| 2 | - | Menghapus sesi akun pelanggan, membersihkan sesi aktif, dan mengarahkan kembali ke Halaman Utama (*Homepage* `/`) atau halaman Login. |

**Alur Alternatif (Alternative Flow)**:
- **A1. Sesi pengguna telah kedaluwarsa secara otomatis (Idle Timeout)**: Sistem langsung mengembalikan status ke *guest* saat pengguna memuat ulang halaman.

---

## 5. Ringkasan Evaluasi & Rekomendasi Sinkronisasi Kode ke Dokumen

| Aspek | Status di PDF Lama | Status di Website Riil (`kopi-sembilan-store`) | Rekomendasi Solusi di Dokumen Baru |
| :--- | :--- | :--- | :--- |
| **Fitur Logout** | Belum ada | Tersedia di route `POST /logout` & tombol navbar/dashboard | Ditambahkan sebagai **UC-11 (Logout)** |
| **Akses Pelacakan** | Hanya via link URL `/order/tracking/{uuid}` | Tersedia juga di halaman `/customer/dashboard` | Ditambahkan di alur alternatif **UC-10 (A3)** |
| **Guest Checkout** | Belum spesifik apakah wajib login | Bebas: bisa checkout tanpa login (guest) maupun login | Ditegaskan pada Deskripsi **UC-07** |
| **Ongkir & Diskon** | Tertulis diskon jika ada | Di UI checkout fokus pada Subtotal + Ongkir Biteship / Pickup Rp 0 | Diperjelas rumusnya di **UC-07** |
| **Restorasi Stok Expired** | Hanya tertulis menutup halaman | Stok di-booking saat checkout, jika batal stok wajib kembali | Ditegaskan pada Reaksi Sistem **UC-08 (A2)** |
| **Kronologi Transfer Bank** | Terbalik (aktor transfer dulu baru sistem tampilkan rekening) | Sistem menampilkan instruksi rekening dulu baru transfer | Dibenahi urutannya pada **UC-09 (Baris 1 & 2)** |
