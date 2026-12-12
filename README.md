# Laboratory Portal
### Sistem Informasi Peminjaman Peralatan Laboratorium

Laboratory Portal adalah aplikasi berbasis web yang dikembangkan untuk mempermudah pengelolaan inventaris dan proses peminjaman peralatan laboratorium di lingkungan perguruan tinggi.

Aplikasi ini menyediakan dua jenis akses utama, yaitu mahasiswa dan administrator. Mahasiswa dapat melihat katalog peralatan laboratorium, mengajukan peminjaman, serta memantau status dan riwayat peminjaman. Administrator dapat mengelola data inventaris, kategori, peminjam, dan transaksi peminjaman melalui panel administrasi.

Proyek ini dikembangkan menggunakan framework Laravel sebagai bagian dari tugas akhir mata kuliah Pemrograman Website.

---

## Daftar Isi

- [Fitur Aplikasi](#fitur-aplikasi)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Struktur Pengguna](#struktur-pengguna)
- [Instalasi dan Konfigurasi](#instalasi-dan-konfigurasi)
- [Konfigurasi Environment](#konfigurasi-environment)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Catatan Keamanan](#catatan-keamanan)
- [Pengembang](#pengembang)

---

## Fitur Aplikasi

### 1. Mahasiswa

- Login menggunakan akun Google melalui Google OAuth.
- Pengisian profil mahasiswa.
- Penautan data peminjam yang sudah terdaftar.
- Verifikasi OTP melalui email untuk proses penautan akun.
- Melihat katalog peralatan laboratorium.
- Melihat detail informasi barang.
- Mengajukan peminjaman peralatan laboratorium.
- Melihat riwayat dan status peminjaman.

### 2. Administrator

- Login menggunakan autentikasi password administrator.
- Dashboard yang menampilkan ringkasan data barang, kategori, peminjam, dan transaksi.
- Mengelola data barang (Create, Read, Update, Delete).
- Mengelola data kategori.
- Mengelola data peminjam.
- Mengelola transaksi peminjaman.
- Memproses pengajuan peminjaman.
- Mengubah status transaksi peminjaman.
- Melihat riwayat perubahan status transaksi.

### 3. Pengelolaan Transaksi

Aplikasi menyediakan beberapa status transaksi untuk memantau proses peminjaman:

| Status | Keterangan |
|---|---|
| Menunggu | Pengajuan peminjaman menunggu pemeriksaan administrator. |
| Disetujui | Pengajuan telah disetujui administrator. |
| Ditolak | Pengajuan tidak disetujui administrator. |
| Dipinjam | Barang sedang dipinjam mahasiswa. |
| Selesai | Proses peminjaman telah selesai. |
| Dibatalkan | Transaksi dibatalkan. |

Aplikasi juga menerapkan pemeriksaan jadwal peminjaman untuk membantu mencegah benturan jadwal penggunaan barang.

---

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi web |
| MySQL | Sistem manajemen basis data |
| Bootstrap 5 | Framework antarmuka pengguna |
| Bootstrap Icons | Ikon antarmuka |
| JavaScript | Interaksi pada halaman web |
| Google OAuth | Autentikasi mahasiswa menggunakan Google |
| SMTP Gmail | Pengiriman kode verifikasi OTP |
| Composer | Manajemen dependensi PHP |
| Node.js dan NPM | Manajemen dependensi dan build aset frontend |

---

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP 8.5 atau versi yang sesuai dengan dependensi proyek.
- Composer.
- MySQL 8 atau versi yang kompatibel.
- Node.js dan NPM.
- Web server lokal, seperti Laragon.

---

## Struktur Pengguna

### Mahasiswa

Mahasiswa dapat mengakses halaman beranda dan katalog barang. Untuk mengajukan peminjaman dan melihat riwayat transaksi, mahasiswa harus login menggunakan akun Google dan melengkapi profil yang diperlukan.

### Administrator

Administrator memiliki akses ke panel administrasi untuk mengelola inventaris, data peminjam, serta transaksi peminjaman. Akses administrator dilindungi menggunakan autentikasi password dan session.

---

## Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi pada lingkungan lokal.

### 1. Clone Repository

```bash
git clone [URL_REPOSITORY]
```

Masuk ke direktori proyek:

```bash
cd PEMWEB-UAS
```

### 2. Install Dependensi

Install dependensi PHP menggunakan Composer:

```bash
composer install
```

Install dependensi frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows:

```bash
copy .env.example .env
```

Sesuaikan konfigurasi database, Google OAuth, SMTP, dan konfigurasi aplikasi lainnya pada file `.env`.

### 4. Generate Application Key

Jalankan perintah:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buat database MySQL dengan nama:

```text
peminjaman_lab
```

Sesuaikan konfigurasi koneksi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=peminjaman_lab
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan struktur tabel database sudah tersedia sebelum aplikasi dijalankan.

**Catatan:** Jika menggunakan database hasil ekspor proyek, impor file SQL yang disediakan ke database `peminjaman_lab`. Jangan mengasumsikan seluruh struktur database tersedia melalui migration Laravel.

### 6. Konfigurasi Google OAuth

Fitur login mahasiswa menggunakan Google OAuth.

Untuk mengaktifkannya, masukkan kredensial Google OAuth pada file `.env`:

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=
```

Pastikan URL callback yang dikonfigurasi pada Google Cloud Console sesuai dengan URL aplikasi yang digunakan.

### 7. Konfigurasi SMTP

Aplikasi menggunakan SMTP untuk mengirimkan kode OTP melalui email.

Contoh konfigurasi SMTP Gmail:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"
```

Isi alamat email pengirim dan Google App Password sesuai konfigurasi akun pengirim.

### 8. Konfigurasi Password Administrator

Aplikasi menggunakan hash password untuk autentikasi administrator.

Isi variabel berikut pada file `.env`:

```env
ADMIN_PASSWORD_HASH=
```

Nilai tersebut harus berupa hash password yang dihasilkan menggunakan mekanisme hashing Laravel, bukan password asli.

### 9. Konfigurasi Penyimpanan File

Buat symbolic link agar foto barang yang tersimpan pada disk public dapat diakses melalui aplikasi:

```bash
php artisan storage:link
```

Pastikan direktori penyimpanan file memiliki izin akses yang sesuai.

### 10. Build Aset Frontend

Jalankan:

```bash
npm run build
```

---

## Menjalankan Aplikasi

Setelah seluruh konfigurasi selesai, jalankan aplikasi menggunakan web server lokal.

Jika menggunakan server pengembangan Laravel, jalankan:

```bash
php artisan serve
```

Kemudian buka alamat berikut pada browser:

```text
http://127.0.0.1:8000
```

Jika menggunakan Laragon, aplikasi juga dapat dijalankan melalui virtual host Laragon sesuai konfigurasi lokal.

---

## Catatan Keamanan

- Jangan mengunggah file `.env` ke repository publik.
- Jangan membagikan kredensial Google OAuth.
- Jangan membagikan Google App Password SMTP.
- Jangan menyimpan password administrator dalam bentuk teks biasa.
- Gunakan file `.env.example` sebagai contoh konfigurasi tanpa kredensial rahasia.

---

## Pengembang

**Mata Kuliah:** Pemrograman Website  
**Dosen Pengampu:** Yulian Ansori, S.Kom., M.Kom.  
**Program Studi:** Informatika  
**Fakultas:** Teknik  
**Universitas:** Universitas Sultan Ageng Tirtayasa  
**Tahun Akademik:** 2026

### Anggota Kelompok

1. Aulana Ibrahim
2. Khoirul Malik
3. Muhammad Rifqi
4. Rivaldo Hasoga Tua Siahaan
5. Syamirzaqi

---

**Laboratory Portal**  
*Sistem Informasi Peminjaman Peralatan Laboratorium*
