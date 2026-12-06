# Informatix Academy

**Platform e-learning berbasis web untuk pengelolaan kursus, pendaftaran siswa, dan aktivitas instruktur.**

<p>
  <img src="https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white" alt="PHP 8+">
  <img src="https://img.shields.io/badge/MySQL%20%2F%20MariaDB-Database-4479A1?logo=mysql&logoColor=white" alt="MySQL / MariaDB">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap 5.3">
  <img src="https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript&logoColor=black" alt="JavaScript">
</p>

## Tentang Project

**Informatix Academy** adalah aplikasi e-learning sederhana yang dikembangkan sebagai project akademik untuk menerapkan konsep **Object-Oriented Programming (OOP) menggunakan PHP Native**. Aplikasi ini menyediakan dua jenis pengguna, yaitu **Instructor** dan **Student**, dengan dashboard dan hak akses yang berbeda.

Instruktur dapat mengelola kursus serta melihat siswa yang mendaftar. Siswa dapat menjelajahi katalog, mencari kursus, mendaftar ke kursus, dan mencetak sertifikat berdasarkan status pendaftaran.

## Fitur

### Fitur umum

- Registrasi dan login pengguna.
- Pengarahan pengguna ke dashboard berdasarkan role.
- Katalog kursus beserta informasi deskripsi, harga, dan gambar.
- Pencarian kursus berdasarkan judul atau deskripsi.

### Instructor

- Dashboard ringkasan jumlah kursus, siswa, dan estimasi pendapatan.
- Menambahkan, mengubah, dan menghapus kursus.
- Melihat daftar siswa yang terdaftar pada kursus yang dikelola.
- Melihat ringkasan pendapatan berdasarkan data pendaftaran dan harga kursus.

### Student

- Melihat katalog kursus.
- Mendaftar ke kursus.
- Melihat kursus yang telah diikuti melalui dashboard siswa.
- Mencetak sertifikat untuk kursus yang telah didaftarkan.

### Aturan role saat registrasi

Aplikasi menetapkan role secara otomatis berdasarkan alamat email:

| Alamat email | Role |
| --- | --- |
| Berakhiran `@informatix.ac.id` | `instructor` |
| Email lainnya | `student` |

Aturan ini merupakan mekanisme sederhana untuk kebutuhan demo/akademik dan **belum menggantikan verifikasi email atau proses persetujuan instruktur**.

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | PHP Native (konsep OOP) |
| Frontend | HTML5, CSS3, JavaScript |
| UI framework | Bootstrap 5.3 |
| Database | MySQL / MariaDB |
| Koneksi database | PHP `mysqli` |
| Ikon | Font Awesome 6.4 |
| Animasi | AOS (Animate On Scroll) |
| Local development server | Apache melalui XAMPP |

Bootstrap, Font Awesome, AOS, dan Google Fonts dimuat melalui CDN, sehingga koneksi internet diperlukan saat membuka bagian tampilan yang menggunakan layanan tersebut.

## Struktur Folder

```text
InformatixAcademy/
├── assets/
│   └── img/                     # Gambar thumbnail kursus
├── classes/
│   ├── Course.php               # Logika pengelolaan kursus dan enrollment
│   └── User.php                 # Logika registrasi dan login pengguna
├── config/
│   └── Database.php             # Konfigurasi koneksi database
├── database/
│   └── informatix-academy-schema.sql  # Struktur database tanpa data pengguna
├── auth_process.php             # Proses registrasi dan login
├── certificate.php              # Tampilan sertifikat yang dapat dicetak
├── dashboard.php                # Pengarah ke dashboard sesuai role
├── dashboard_instructor.php     # Dashboard instruktur
├── dashboard_student.php        # Dashboard siswa
├── delete_course.php            # Proses penghapusan kursus
├── edit_course.php              # Proses dan halaman edit kursus
├── earnings.php                 # Ringkasan pendapatan instruktur
├── enroll_process.php           # Proses pendaftaran kursus
├── index.php                    # Halaman utama dan katalog kursus
├── login.php                    # Halaman login
├── logout.php                   # Proses logout
├── register.php                 # Halaman registrasi
├── students.php                 # Daftar siswa milik instruktur
└── README.md
```

## Database

Database menggunakan tiga tabel utama:

| Tabel | Fungsi |
| --- | --- |
| `users` | Menyimpan akun pengguna dan role (`student` atau `instructor`). |
| `courses` | Menyimpan informasi kursus dan instruktur pemilik kursus. |
| `enrollments` | Menyimpan hubungan pendaftaran antara siswa dan kursus. |

Relasi utama:

- Satu instruktur dapat memiliki banyak kursus.
- Satu siswa dapat memiliki banyak pendaftaran kursus.
- Satu kursus dapat memiliki banyak pendaftaran siswa.

File `database/informatix-academy-schema.sql` berisi **struktur tabel dan relasi saja**. Data pengguna dari database pengembangan tidak disertakan.

## Cara Menjalankan Project

### Persyaratan

- Windows, Linux, atau macOS.
- XAMPP atau lingkungan server lokal sejenis.
- PHP 8.0 atau lebih baru.
- MySQL atau MariaDB.
- Browser modern.

### 1. Clone repository

Ganti `USERNAME` dengan username GitHub pemilik repository.

```bash
git clone https://github.com/USERNAME/informatix-academy.git
```

Letakkan folder project di direktori web server, misalnya:

```text
C:\xampp\htdocs\InformatixAcademy
```

Jika repository hasil clone memiliki nama folder berbeda, sesuaikan nama folder pada langkah berikutnya.

### 2. Jalankan Apache dan MySQL

Buka XAMPP Control Panel, kemudian aktifkan **Apache** dan **MySQL**.

### 3. Import database

1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu **Import**.
3. Pilih file `database/informatix-academy-schema.sql` dari folder project.
4. Jalankan proses import.

File SQL tersebut akan membuat database bernama `informatix-academy` beserta tabel-tabel yang diperlukan.

### 4. Sesuaikan konfigurasi koneksi database

Buka `config/Database.php`. Sesuaikan konfigurasi koneksi dengan lingkungan lokal. Nama database pada file schema adalah `informatix-academy`, jadi samakan nilai `$db_name` dengan nama tersebut.

Contoh konfigurasi XAMPP lokal:

```php
private $host = "localhost";
private $user = "root";
private $pass = "";
private $db_name = "informatix-academy";
```

Jika MySQL lokal menggunakan username atau password berbeda, sesuaikan nilainya.

### 5. Buka aplikasi

Akses alamat berikut melalui browser:

```text
http://localhost/InformatixAcademy/
```

### 6. Buat akun

Gunakan halaman registrasi untuk membuat akun pertama:

- Daftar menggunakan email yang berakhiran `@informatix.ac.id` untuk mendapatkan role Instructor.
- Gunakan email lainnya untuk mendapatkan role Student.

Database schema yang disertakan tidak berisi akun demo. Buat akun melalui halaman registrasi setelah database berhasil diimpor.

## Catatan Pengembangan

Project ini merupakan implementasi akademik/prototipe dan masih memiliki beberapa batasan yang dapat dikembangkan lebih lanjut:

- Penetapan role Instructor berdasarkan domain email belum disertai verifikasi kepemilikan email.
- Fitur sertifikat saat ini memeriksa apakah pengguna telah terdaftar pada kursus. Aplikasi belum memiliki modul materi, pelacakan progres, atau validasi penyelesaian kursus.
- Belum tersedia payment gateway; informasi pendapatan merupakan perhitungan dari harga kursus dan data pendaftaran.
- Konfigurasi database masih ditulis langsung di `config/Database.php`; penggunaan environment variables seperti `.env` dapat ditambahkan untuk deployment.
- Mekanisme autentikasi perlu ditinjau dan diperkuat sebelum aplikasi digunakan pada lingkungan produksi.

## Rencana Pengembangan

- [ ] Menambahkan modul materi dan pelacakan progres belajar.
- [ ] Menentukan syarat kelulusan sebelum sertifikat dapat diterbitkan.
- [ ] Menambahkan verifikasi email dan pengelolaan role instruktur.
- [ ] Mengintegrasikan payment gateway.
- [ ] Memindahkan konfigurasi sensitif ke environment variables.
- [ ] Menambahkan pengujian dan peningkatan keamanan aplikasi.

## Author

**Muhamad Alif Farras Syakir**  
Informatics Engineering Student

---

Project ini dibuat untuk keperluan pembelajaran dan pengembangan kemampuan pemrograman web menggunakan PHP Native, OOP, dan MySQL.
