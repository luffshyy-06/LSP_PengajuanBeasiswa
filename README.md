# LSP Pengajuan Beasiswa

**Beasiswa LSP** adalah aplikasi web untuk publikasi program beasiswa, pendaftaran akun, pengajuan dokumen, dan verifikasi pembayaran. Applicant dapat memantau pengajuan dan membaca informasi dari periode yang telah ditutup. Admin dapat meninjau pendaftar, mengelola program, memeriksa bukti transfer, dan menerbitkan pengumuman.

![Beranda portal Beasiswa LSP dengan program aktif dan pengumuman](docs/screenshots/publik/beranda.jpg)

## Daftar Isi

- [Fitur dan Tangkapan Layar](#fitur-dan-tangkapan-layar)
- [Alur Bisnis](#alur-bisnis)
- [Teknologi dan Kebutuhan Sistem](#teknologi-dan-kebutuhan-sistem)
- [Instalasi dan Menjalankan Aplikasi](#instalasi-dan-menjalankan-aplikasi)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Database](#database)
- [Aturan Akses dan Validasi](#aturan-akses-dan-validasi)
- [Struktur Proyek](#struktur-proyek)
- [Pengujian](#pengujian)

## Fitur dan Tangkapan Layar

Buka setiap bagian untuk melihat tangkapan layar dari aplikasi dengan data demo. Klik gambar untuk melihat ukuran penuh.

### Portal Publik

<details>
<summary><strong>Panduan pendaftaran di beranda</strong></summary>

Bagian Cara Mendaftar menjelaskan urutan yang dapat diikuti pengunjung sebelum membuat akun.

[![Bagian Cara Mendaftar pada beranda](docs/screenshots/publik/cara-mendaftar.jpg)](docs/screenshots/publik/cara-mendaftar.jpg)

</details>

<details>
<summary><strong>Katalog dan detail beasiswa</strong></summary>

Pengunjung dapat melihat program yang sedang atau akan dibuka, termasuk periode, jadwal pendaftaran, biaya, dan deskripsi.

| Katalog beasiswa publik | Detail beasiswa dan akses ke formulir pengajuan |
| --- | --- |
| [![Katalog beasiswa publik](docs/screenshots/publik/katalog.jpg)](docs/screenshots/publik/katalog.jpg) | [![Detail beasiswa dan akses ke formulir pengajuan](docs/screenshots/publik/detail-beasiswa.jpg)](docs/screenshots/publik/detail-beasiswa.jpg) |

</details>

<details>
<summary><strong>Pengumuman publik</strong></summary>

Pengumuman dapat terkait dengan program tertentu atau berlaku umum.

| Daftar pengumuman publik | Detail pengumuman publik |
| --- | --- |
| [![Daftar pengumuman publik](docs/screenshots/publik/pengumuman.jpg)](docs/screenshots/publik/pengumuman.jpg) | [![Detail pengumuman publik](docs/screenshots/publik/detail-pengumuman.jpg)](docs/screenshots/publik/detail-pengumuman.jpg) |

</details>

<details>
<summary><strong>Registrasi dan login</strong></summary>

Applicant mendaftar dengan mengisi profil. Form login digunakan oleh applicant dan admin.

| Formulir pendaftaran akun | Halaman login |
| --- | --- |
| [![Formulir pendaftaran akun](docs/screenshots/publik/registrasi.jpg)](docs/screenshots/publik/registrasi.jpg) | [![Halaman login](docs/screenshots/publik/login.jpg)](docs/screenshots/publik/login.jpg) |

</details>

### Applicant

<details>
<summary><strong>Status verifikasi akun dan dashboard</strong></summary>

Applicant bisa melihat keputusan verifikasi akun. Dashboard merangkum beasiswa yang dibuka, pengajuan, dan pembayaran setelah akun disetujui.

| Akun menunggu verifikasi | Akun disetujui beserta waktu verifikasi WIB |
| --- | --- |
| [![Akun menunggu verifikasi](docs/screenshots/applicant/status-menunggu.jpg)](docs/screenshots/applicant/status-menunggu.jpg) | [![Akun disetujui beserta waktu verifikasi WIB](docs/screenshots/applicant/status-disetujui.jpg)](docs/screenshots/applicant/status-disetujui.jpg) |

| Akun ditolak | Dashboard applicant |
| --- | --- |
| [![Akun ditolak](docs/screenshots/applicant/status-ditolak.jpg)](docs/screenshots/applicant/status-ditolak.jpg) | [![Dashboard applicant](docs/screenshots/applicant/dashboard.jpg)](docs/screenshots/applicant/dashboard.jpg) |

</details>

<details>
<summary><strong>Daftar dan arsip beasiswa</strong></summary>

Tombol Beasiswa Ditutup membuka arsip. Detail arsip memuat informasi periode sebelumnya, termasuk syarat jika ditulis pada deskripsi. Label Sudah diajukan menuju detail pengajuan milik applicant.

| Daftar beasiswa dengan label Sudah diajukan | Arsip beasiswa yang ditutup |
| --- | --- |
| [![Daftar beasiswa dengan label Sudah diajukan](docs/screenshots/applicant/daftar-beasiswa.jpg)](docs/screenshots/applicant/daftar-beasiswa.jpg) | [![Arsip beasiswa yang ditutup](docs/screenshots/applicant/arsip-beasiswa.jpg)](docs/screenshots/applicant/arsip-beasiswa.jpg) |

| Detail arsip dan contoh persyaratan | Detail program yang sedang menerima pengajuan |
| --- | --- |
| [![Detail arsip dan contoh persyaratan](docs/screenshots/applicant/detail-arsip.jpg)](docs/screenshots/applicant/detail-arsip.jpg) | [![Detail program yang sedang menerima pengajuan](docs/screenshots/applicant/detail-beasiswa.jpg)](docs/screenshots/applicant/detail-beasiswa.jpg) |

</details>

<details>
<summary><strong>Mengirim dan memantau pengajuan</strong></summary>

Applicant mengisi motivasi, mengunggah dokumen PDF, dan memantau keputusan admin lewat Pengajuan Saya.

| Formulir pengajuan beasiswa | Daftar pengajuan applicant |
| --- | --- |
| [![Formulir pengajuan beasiswa](docs/screenshots/applicant/formulir-pengajuan.jpg)](docs/screenshots/applicant/formulir-pengajuan.jpg) | [![Daftar pengajuan applicant](docs/screenshots/applicant/pengajuan-saya.jpg)](docs/screenshots/applicant/pengajuan-saya.jpg) |

**Detail pengajuan dan akses unduh dokumen**

[![Detail pengajuan dan akses unduh dokumen](docs/screenshots/applicant/detail-pengajuan.jpg)](docs/screenshots/applicant/detail-pengajuan.jpg)

</details>

<details>
<summary><strong>Pengingat, konfirmasi, dan kirim ulang pembayaran</strong></summary>

Pengingat muncul untuk pengajuan yang disetujui dan masih memerlukan bukti transfer. Bukti yang telah dikirim menunggu verifikasi. Bukti yang ditolak dapat diganti melalui Kirim ulang bukti.

| Pengingat dan riwayat konfirmasi pembayaran | Formulir konfirmasi dengan pilihan rekening aktif |
| --- | --- |
| [![Pengingat dan riwayat konfirmasi pembayaran](docs/screenshots/applicant/pengingat-pembayaran.jpg)](docs/screenshots/applicant/pengingat-pembayaran.jpg) | [![Formulir konfirmasi dengan pilihan rekening aktif](docs/screenshots/applicant/konfirmasi-pembayaran.jpg)](docs/screenshots/applicant/konfirmasi-pembayaran.jpg) |

| Detail pembayaran yang ditolak dan tombol kirim ulang | Formulir kirim ulang bukti transfer |
| --- | --- |
| [![Detail pembayaran yang ditolak dan tombol kirim ulang](docs/screenshots/applicant/detail-pembayaran.jpg)](docs/screenshots/applicant/detail-pembayaran.jpg) | [![Formulir kirim ulang bukti transfer](docs/screenshots/applicant/kirim-ulang-bukti.jpg)](docs/screenshots/applicant/kirim-ulang-bukti.jpg) |

</details>

<details>
<summary><strong>Pengumuman dan profil</strong></summary>

Applicant dapat membaca pengumuman dari menu pendaftar dan memperbarui data profil.

| Daftar pengumuman di halaman applicant | Detail pengumuman di halaman applicant |
| --- | --- |
| [![Daftar pengumuman di halaman applicant](docs/screenshots/applicant/pengumuman.jpg)](docs/screenshots/applicant/pengumuman.jpg) | [![Detail pengumuman di halaman applicant](docs/screenshots/applicant/detail-pengumuman.jpg)](docs/screenshots/applicant/detail-pengumuman.jpg) |

| Informasi profil applicant | Formulir ubah profil |
| --- | --- |
| [![Informasi profil applicant](docs/screenshots/applicant/profil.jpg)](docs/screenshots/applicant/profil.jpg) | [![Formulir ubah profil](docs/screenshots/applicant/ubah-profil.jpg)](docs/screenshots/applicant/ubah-profil.jpg) |

</details>

### Admin

<details>
<summary><strong>Dashboard dan verifikasi akun</strong></summary>

Dashboard merangkum aktivitas yang perlu ditinjau. Admin membuka detail pendaftar untuk menyetujui atau menolak akun.

| Dashboard admin | Daftar akun pendaftar dan statusnya |
| --- | --- |
| [![Dashboard admin](docs/screenshots/admin/dashboard.jpg)](docs/screenshots/admin/dashboard.jpg) | [![Daftar akun pendaftar dan statusnya](docs/screenshots/admin/daftar-pendaftar.jpg)](docs/screenshots/admin/daftar-pendaftar.jpg) |

**Detail pendaftar dan tombol keputusan**

[![Detail pendaftar dan tombol keputusan](docs/screenshots/admin/verifikasi-pendaftar.jpg)](docs/screenshots/admin/verifikasi-pendaftar.jpg)

</details>

<details>
<summary><strong>Pengelolaan beasiswa</strong></summary>

Admin mengisi nama, periode, jadwal WIB, biaya, deskripsi, dan gambar sampul. Detail menampilkan tindakan ubah dan hapus sesuai aturan proyek.

| Daftar beasiswa pada panel admin | Detail beasiswa dan tindakan administrasi |
| --- | --- |
| [![Daftar beasiswa pada panel admin](docs/screenshots/admin/kelola-beasiswa.jpg)](docs/screenshots/admin/kelola-beasiswa.jpg) | [![Detail beasiswa dan tindakan administrasi](docs/screenshots/admin/detail-beasiswa.jpg)](docs/screenshots/admin/detail-beasiswa.jpg) |

| Formulir tambah beasiswa | Formulir ubah beasiswa |
| --- | --- |
| [![Formulir tambah beasiswa](docs/screenshots/admin/tambah-beasiswa.jpg)](docs/screenshots/admin/tambah-beasiswa.jpg) | [![Formulir ubah beasiswa](docs/screenshots/admin/ubah-beasiswa.jpg)](docs/screenshots/admin/ubah-beasiswa.jpg) |

</details>

<details>
<summary><strong>Verifikasi pengajuan dan pembayaran</strong></summary>

Admin dapat mengunduh dokumen pengajuan dan bukti transfer, lalu mengambil keputusan untuk pengajuan atau pembayaran yang menunggu verifikasi.

| Daftar pengajuan beasiswa | Pemeriksaan pengajuan dan unduh dokumen |
| --- | --- |
| [![Daftar pengajuan beasiswa](docs/screenshots/admin/daftar-pengajuan.jpg)](docs/screenshots/admin/daftar-pengajuan.jpg) | [![Pemeriksaan pengajuan dan unduh dokumen](docs/screenshots/admin/verifikasi-pengajuan.jpg)](docs/screenshots/admin/verifikasi-pengajuan.jpg) |

| Daftar pembayaran masuk | Pemeriksaan pembayaran dan unduh bukti transfer |
| --- | --- |
| [![Daftar pembayaran masuk](docs/screenshots/admin/daftar-pembayaran.jpg)](docs/screenshots/admin/daftar-pembayaran.jpg) | [![Pemeriksaan pembayaran dan unduh bukti transfer](docs/screenshots/admin/verifikasi-pembayaran.jpg)](docs/screenshots/admin/verifikasi-pembayaran.jpg) |

</details>

<details>
<summary><strong>Pengelolaan rekening bank</strong></summary>

Admin mengelola rekening tujuan transfer dan status aktifnya.

| Daftar rekening tujuan dan status aktif | Formulir tambah rekening bank |
| --- | --- |
| [![Daftar rekening tujuan dan status aktif](docs/screenshots/admin/rekening-bank.jpg)](docs/screenshots/admin/rekening-bank.jpg) | [![Formulir tambah rekening bank](docs/screenshots/admin/tambah-rekening.jpg)](docs/screenshots/admin/tambah-rekening.jpg) |

**Formulir ubah rekening bank**

[![Formulir ubah rekening bank](docs/screenshots/admin/ubah-rekening.jpg)](docs/screenshots/admin/ubah-rekening.jpg)

</details>

<details>
<summary><strong>Pengelolaan pengumuman</strong></summary>

Admin dapat menambah, mengubah, dan menghapus pengumuman dengan gambar sampul opsional dan pilihan beasiswa terkait.

| Daftar pengumuman pada panel admin | Detail pengumuman dan tindakan administrasi |
| --- | --- |
| [![Daftar pengumuman pada panel admin](docs/screenshots/admin/kelola-pengumuman.jpg)](docs/screenshots/admin/kelola-pengumuman.jpg) | [![Detail pengumuman dan tindakan administrasi](docs/screenshots/admin/detail-pengumuman.jpg)](docs/screenshots/admin/detail-pengumuman.jpg) |

| Formulir tambah pengumuman | Formulir ubah pengumuman |
| --- | --- |
| [![Formulir tambah pengumuman](docs/screenshots/admin/tambah-pengumuman.jpg)](docs/screenshots/admin/tambah-pengumuman.jpg) | [![Formulir ubah pengumuman](docs/screenshots/admin/ubah-pengumuman.jpg)](docs/screenshots/admin/ubah-pengumuman.jpg) |

</details>

## Alur Bisnis

### Registrasi dan verifikasi akun

```mermaid
flowchart TD
    A["Pengunjung mendaftar"] --> B["Applicant masuk dan membuka Status Verifikasi Akun"]
    B --> C["Akun menunggu verifikasi"]
    C --> D{"Keputusan admin"}
    D -->|Setujui| E["Applicant dapat membuka dashboard dan fitur pengajuan"]
    D -->|Tolak| F["Applicant dapat melihat status ditolak"]
```

### Pengajuan beasiswa dan pembayaran

```mermaid
flowchart TD
    A["Applicant dengan akun disetujui memilih beasiswa"] --> B{"Pendaftaran sedang dibuka?"}
    B -->|Belum dibuka| C["Baca detail dan jadwal pembukaan"]
    B -->|Sudah ditutup| D["Baca informasi periode sebelumnya melalui arsip"]
    B -->|Sedang dibuka| E{"Sudah pernah mengajukan?"}
    E -->|Ya| F["Lihat detail pengajuan"]
    E -->|Belum| G["Isi motivasi dan unggah PDF"]
    G --> H["Pengajuan menunggu verifikasi"]
    H --> I{"Keputusan admin"}
    I -->|Tolak| J["Pengajuan ditolak"]
    I -->|Setujui| K["Pengingat konfirmasi muncul di Pembayaran"]
    K --> L["Pilih rekening aktif dan unggah bukti transfer"]
    L --> M["Bukti menunggu verifikasi"]
    M --> N{"Keputusan admin"}
    N -->|Setujui| O["Pembayaran disetujui"]
    N -->|Tolak| P["Pengingat muncul kembali dan bukti bisa dikirim ulang"]
    P --> L
```

### Arti status

| Status | Akun applicant | Pengajuan beasiswa | Pembayaran |
| --- | --- | --- | --- |
| `pending` | Menunggu keputusan verifikasi akun | Dokumen menunggu pemeriksaan | Bukti transfer menunggu pemeriksaan |
| `approved` | Fitur applicant dapat diakses | Applicant dapat mengirim bukti pembayaran | Admin menerima bukti transfer |
| `rejected` | Applicant dapat melihat hasil verifikasi akun | Pengajuan tidak dapat dilanjutkan ke pembayaran | Applicant dapat mengirim bukti pengganti untuk pengajuan yang disetujui |

## Teknologi dan Kebutuhan Sistem

| Komponen | Kebutuhan |
| --- | --- |
| Backend | Laravel 12 dan PHP 8.2 atau lebih baru sesuai dependensi Composer |
| Halaman dan antarmuka | Blade, Bootstrap 5.3.3, Bootstrap Icons, CSS dan JavaScript |
| Database | SQLite untuk instalasi cepat dan pengujian atau MySQL untuk pengembangan lokal |
| Dependensi PHP | Composer 2 serta ekstensi seperti PDO, `pdo_sqlite` atau `pdo_mysql`, `dom`, `mbstring`, `fileinfo`, dan `openssl` |
| Pengembangan aset | npm dan Vite 7. Vite memerlukan Node.js 20.19+ atau 22.12+ |
| Pengujian | PHPUnit 11 dengan SQLite dalam memori |

## Instalasi dan Menjalankan Aplikasi

### 1. Ambil proyek dan pasang dependensi

```bash
git clone https://github.com/luffshyy-06/LSP_PengajuanBeasiswa.git
cd LSP_PengajuanBeasiswa
composer install
```

Untuk instalasi baru di Windows PowerShell, salin konfigurasi contoh dan buat kunci aplikasi.

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Di macOS atau Linux, gunakan `cp .env.example .env` untuk menyalin konfigurasi.

### 2. Pilih database lokal

**SQLite**

Gunakan `DB_CONNECTION=sqlite` pada `.env`. Buat berkas database jika belum tersedia, lalu jalankan migrasi dan seeder.

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
```

**MySQL atau XAMPP**

Nyalakan MySQL, buat database kosong bernama `lsp_beasiswa`, lalu atur koneksinya dalam `.env`. Isi nama pengguna dan kata sandi sesuai server lokal Anda.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lsp_beasiswa
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
```

### 3. Jalankan server

```bash
php artisan serve
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000). Halaman utama memakai CSS dan JavaScript dari `public/` serta Bootstrap dari CDN. Jika ingin mengembangkan atau membangun aset melalui Vite, jalankan perintah berikut dari direktori proyek.

```bash
npm install
npm run build
```

Gunakan `npm run dev` sebagai pengganti `npm run build` untuk menjalankan Vite selama pengembangan.

### Akun admin untuk pengembangan lokal

Seeder membuat akun berikut saat `APP_ENV` bernilai `local` atau `testing`.

| Nama | Email login | Kata sandi demo |
| --- | --- | --- |
| Admin | `admin@gmail.com` | `admin` |
| Admin Dua | `admin2@beasiswa.test` | `BeasiswaDua26!` |
| Admin Tiga | `admin3@beasiswa.test` | `BeasiswaTiga26!` |

Untuk mencoba alur applicant, buat akun melalui halaman **Daftar Akun**. Sampel beasiswa, pengajuan, dan bukti transfer dalam tangkapan layar menggunakan data fiktif yang dibuat khusus untuk dokumentasi.

## Panduan Penggunaan

### Applicant

1. Pilih **Daftar Akun**, lengkapi profil, lalu login.
2. Pantau **Status Verifikasi Akun** sampai admin menyetujui akun.
3. Buka **Daftar Beasiswa**, periksa detail program, lalu kirim motivasi dan PDF melalui **Ajukan beasiswa** selama pendaftaran dibuka.
4. Pantau keputusan di **Pengajuan Saya** atau klik **Sudah diajukan** pada kartu program.
5. Setelah pengajuan disetujui, buka **Pembayaran**. Pilih rekening aktif, isi nama pengirim dan tanggal transfer, lalu unggah bukti.
6. Jika bukti ditolak, gunakan **Kirim ulang bukti** untuk mengunggah bukti pengganti. Buka **Beasiswa Ditutup** untuk meninjau informasi periode sebelumnya.

### Admin

1. Login dengan akun admin. Buka **Verifikasi Pendaftar** untuk meninjau dan memutuskan pendaftaran akun.
2. Di **Beasiswa**, buat program dan isi periode, jadwal, biaya, deskripsi persyaratan, serta gambar sampul jika tersedia.
3. Tambahkan dan aktifkan rekening tujuan di **Rekening Bank**.
4. Di **Pengajuan Beasiswa**, buka detail dan unduh PDF sebelum menyetujui atau menolak pengajuan.
5. Di **Pembayaran**, buka detail dan unduh bukti transfer sebelum memutuskan statusnya.
6. Di **Pengumuman**, buat informasi umum atau pilih program terkait agar pengunjung dan applicant dapat membacanya.

## Database

| Tabel | Data yang disimpan |
| --- | --- |
| `users` | Nama pengguna, email, kata sandi ter-hash, dan peran |
| `applicants` | Profil pendaftar, status akun, admin pemeriksa, dan waktu verifikasi |
| `scholarships` | Program, periode, deskripsi, jadwal, biaya, dan gambar sampul |
| `scholarship_applications` | Applicant, beasiswa, motivasi, dokumen PDF, dan hasil verifikasi |
| `bank_accounts` | Bank, nomor rekening, nama pemilik, dan status aktif |
| `payments` | Pengajuan terkait, rekening, nama pengirim, tanggal transfer, bukti, dan hasil verifikasi |
| `announcements` | Judul, isi, gambar sampul, penulis, dan program terkait jika ada |

```mermaid
erDiagram
    USERS ||--o| APPLICANTS : memiliki
    USERS o|--o{ APPLICANTS : memverifikasi
    USERS ||--o{ SCHOLARSHIPS : membuat
    USERS ||--o{ ANNOUNCEMENTS : menulis
    APPLICANTS ||--o{ SCHOLARSHIP_APPLICATIONS : mengirim
    SCHOLARSHIPS ||--o{ SCHOLARSHIP_APPLICATIONS : menerima
    USERS o|--o{ SCHOLARSHIP_APPLICATIONS : meninjau
    SCHOLARSHIP_APPLICATIONS ||--o| PAYMENTS : memiliki
    BANK_ACCOUNTS ||--o{ PAYMENTS : menerima
    USERS o|--o{ PAYMENTS : memverifikasi
    SCHOLARSHIPS o|--o{ ANNOUNCEMENTS : terkait
```

## Aturan Akses dan Validasi

- Fitur utama applicant memerlukan akun yang disetujui. Admin menggunakan panel dengan pemeriksaan peran terpisah.
- Setiap applicant memiliki maksimal satu pengajuan per beasiswa. Setiap pengajuan memiliki maksimal satu catatan pembayaran, termasuk saat bukti ditolak lalu diganti.
- Pengajuan baru hanya diterima selama periode pendaftaran dibuka. Arsip menampilkan periode yang telah berakhir dan menyediakan detailnya untuk dibaca.
- Applicant dan admin dapat melihat jadwal beasiswa dan tanggal pengumuman dalam WIB. Halaman verifikasi akun juga menampilkan WIB. Jadwal dibaca sebagai WIB saat diinput dan disimpan dalam UTC.
- Dokumen pengajuan menerima PDF maksimal 5 MB. Bukti transfer menerima JPG, JPEG, atau PNG maksimal 2 MB. Gambar sampul menerima JPG, JPEG, PNG, atau WebP maksimal 4 MB dengan dimensi maksimal 5.000 × 5.000 piksel.
- Unduhan dokumen pengajuan dan bukti transfer diperiksa berdasarkan pemilik pengajuan atau peran admin.
- Admin dapat menghapus beasiswa dan rekening yang belum tercatat dalam pengajuan atau pembayaran terkait.

## Struktur Proyek

```text
app/
├── Http/Controllers/Admin/       Panel dan verifikasi admin
├── Http/Controllers/Applicant/   Katalog, profil, pengajuan, dan pembayaran applicant
├── Http/Middleware/             Pemeriksaan peran dan status akun
├── Models/                      Model dan relasi Eloquent
└── Services/                    Pengelolaan gambar sampul
database/
├── migrations/                  Skema database
└── seeders/                     Akun admin untuk pengembangan lokal
docs/screenshots/                Galeri tangkapan layar README
public/                          CSS, JavaScript, dan gambar antarmuka
resources/views/                 Template Blade
routes/web.php                   Rute publik, autentikasi, admin, dan applicant
tests/Feature/                   Uji fitur dan alur verifikasi
```

## Pengujian

Jalankan suite tes dari direktori proyek.

```bash
php artisan test
```

Tes menggunakan SQLite dalam memori. Suite ini menguji akses per peran, verifikasi akun, katalog dan arsip beasiswa, pengajuan PDF, konfirmasi dan kirim ulang pembayaran, pengumuman, serta penayangan jadwal dalam WIB.
