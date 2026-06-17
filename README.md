# Proyek Sistem Informasi Peminjaman Buku

Proyek ini dibangun menggunakan framework **CodeIgniter 4**. Sistem ini dirancang untuk mengelola transaksi peminjaman buku perpustakaan, termasuk fitur generate QR Code untuk verifikasi data.

## 🚀 Fitur Utama
* Dashboard Admin yang responsif.
* Manajemen data peminjaman buku.
* Generate QR Code otomatis untuk setiap transaksi.
* Data *real-time* untuk status pengembalian.

## 🛠️ Persyaratan Sistem
Pastikan perangkat Anda sudah menginstal:
* **PHP** 8.x atau lebih baru.
* **Composer** (Manajer dependensi PHP).
* **MySQL** (XAMPP/Laragon/WAMP).
* **Git**.

## 📥 Cara Instalasi di Localhost

1.  **Clone repositori ini:**
    Buka terminal (CMD/PowerShell) atau Git Bash, arahkan direktori ke folder `htdocs` XAMPP Anda:
    ```bash
    cd C:\xampp\htdocs

    Lakukan clone repositori:
    ```bash
    git clone [https://github.com/khaliqkikumyustio/Web-Peminjaman-buku-Perpustakaan.git](https://github.com/khaliqkikumyustio/Web-Peminjaman-buku-Perpustakaan.git)
    ```

2.  **Masuk ke direktori proyek:**
    ```bash
    cd Web-Peminjaman-buku-Perpustakaan
    ```

3.  **Install dependensi:**
    Pastikan pada file composer.json
    ctrl+f lalu ketik ini endroid/qr-code dan ubah versinya "endroid/qr-code": "^4.0"
    Pastikan versi php kalian 8.2 ya
    cara ceknya salin code ini ke cmd kalian php -v
    kalau udah 8.2 bisa
    Jalankan perintah berikut untuk mengunduh library yang dibutuhkan:
    ```bash
    composer install
    ```

4.  **Konfigurasi Environment:**
    - Salin file `env` menjadi `.env`:
      ```bash
      cp env .env
      ```
    - Buka file `.env` di text editor Anda, lalu sesuaikan konfigurasi database:
      ```env
      CI_ENVIRONMENT = development

      app.baseURL = 'http://localhost:8080/'
      
      database.default.hostname = localhost
      database.default.database = perpus_db  *note tolong sesuaikan namanya dengan database
      database.default.username = root
      database.default.password = 
      database.default.DBDriver = MySQLi
      database.default.DBPrefix =
      database.default.port = 3306 *note tolong sesuaikan dengan port pada MYSQL

      session.driver = 'CodeIgniter\Session\Handlers\FileHandler'
      session.savePath = ci_session
      ```

5.  **Database INI JIKA ANDA BELUM PUNYA YAA:**
    - Buka phpMyAdmin, buat database baru.
    - Import file `perpus_db.sql` yang ada di folder root proyek ini.

6.  **Persiapan Folder:**
    - Pastikan folder `public/Assets/qr_code/`, `public/Assets/CoverBuku/`, dan `public/Assets/E-Book/`sudah ada. Jika belum, buat secara manual.
    - Pastikan folder tersebut memiliki izin akses tulis (*writable*) agar sistem dapat menyimpan file QR Code.

7.  **Jalankan Aplikasi:**
    ```bash
    php spark serve
    ```
    Akses aplikasi melalui browser di: `http://localhost:8080`

## 👥 Kontributor
Proyek ini dikerjakan oleh tim:
- Khaliq Kikum Yustio 
- Eka Zahra
- Rangga
- Raden 

---
*Dibuat untuk memenuhi tugas Pemrograman Web.*