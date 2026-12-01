<div align="center">

# Perdi — Personal Portfolio

Portofolio pribadi berbasis Laravel untuk menampilkan profil, keahlian, proyek, dan pengalaman.

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)

</div>

## Tentang proyek

Proyek ini dibuat sebagai latihan setup Laravel dan koneksi MySQL, sekaligus sebagai website portofolio. Halaman utama Laravel ada di `/`, sedangkan website portofolio ada di `/portfolio`.

### Fitur

- Halaman portofolio responsif.
- Endpoint API untuk profil, keahlian, proyek, pengalaman, dan sertifikat.
- Model Eloquent dan migration untuk mengelola struktur data.
- Konfigurasi database lokal melalui file `.env`.

> **Catatan data:** migration dan model database tersedia di repository, tetapi database MySQL beserta isinya tidak disimpan di GitHub. Halaman `/portfolio` saat ini membaca konten dari `config/portfolio.php`. Beberapa endpoint API mengambil data dari database, sementara sebagian lainnya masih membaca konfigurasi tersebut.

## Screenshot

![Halaman welcome Laravel dengan kartu identitas dan status database](docs/screenshots/lat-4a-welcome.png)

## Teknologi

| Teknologi | Versi / penggunaan |
| --- | --- |
| PHP | 8.3.36 saat pengujian |
| Laravel | 10.50.4 |
| Composer | 2.10.3 |
| MySQL | Database lokal, nama database `portofolio_web` |

## Menjalankan secara lokal

### Persyaratan

- PHP 8.1 atau lebih baru dan ekstensi PHP yang dibutuhkan Laravel.
- Composer.
- MySQL, misalnya dari XAMPP atau Laragon.

### Langkah

1. Clone repository dan masuk ke folder proyek.
2. Pasang dependency PHP:

   ```bash
   composer install
   ```

3. Siapkan file `.env` dari `.env.example` jika belum tersedia, lalu atur koneksi database:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portofolio_web
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan nama database, username, dan password dengan instalasi MySQL kamu. Buat database `portofolio_web` terlebih dahulu melalui phpMyAdmin atau MySQL client.

4. Buat application key, bersihkan cache konfigurasi, dan jalankan migration:

   ```bash
   php artisan key:generate
   php artisan config:clear
   php artisan migrate
   ```

5. Jalankan server lokal:

   ```bash
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000` atau `http://127.0.0.1:8000/portfolio`.

## API

Endpoint API portofolio tersedia di:

| Method | Endpoint |
| --- | --- |
| `GET` | `/api/portfolio/profile` |
| `GET` | `/api/portfolio/skills` |
| `GET` | `/api/portfolio/projects` |
| `GET` | `/api/portfolio/projects/{slug}` |
| `GET` | `/api/portfolio/experiences` |
| `GET` | `/api/portfolio/certificates` |

Endpoint GET mengambil data dari tabel MySQL dan menggunakan format respons JSON yang konsisten:

```json
{
  "status": "success",
  "message": "Skills retrieved successfully.",
  "data": {
    "total": 0,
    "items": []
  }
}
```

Field timestamp (`created_at` dan `updated_at`) tidak disertakan. Detail proyek dicari berdasarkan slug; slug yang tidak ditemukan mengembalikan HTTP 404. Panel **API Status** di halaman utama menyediakan tautan ke endpoint publik. Untuk CORS, origin wildcard hanya aktif pada environment lokal; atur `CORS_ALLOWED_ORIGINS` dengan origin frontend yang spesifik di environment lain.

## Struktur penting

| Folder / file | Keterangan |
| --- | --- |
| `app/Http/Controllers` | Controller halaman dan API |
| `app/Models` | Model Eloquent |
| `config/portfolio.php` | Data konten portofolio yang digunakan halaman utama |
| `config/database.php` | Konfigurasi koneksi database Laravel |
| `database/migrations` | Definisi tabel dan relasi database |
| `resources/views` | Template halaman Blade |
| `routes` | Route web dan API |

## Identitas tugas

- **Nama:** Perdi
- **NPM:** 24312212
- **Kelas:** Informatika Angkatan 2024
- **Branch:** `Lat-4a_SetupLaravel`
- **Repository:** [perdi24312212-web/portolio](https://github.com/perdi24312212-web/portolio)

Jangan unggah file `.env` atau kredensial database ke repository. Gunakan `.env.example` hanya sebagai template tanpa password atau rahasia.

## Latihan 4B - Database, model, dan seeder

ERD portofolio terdiri dari tujuh tabel berikut. `profiles`, `experiences`, `certificates`, dan `messages` berdiri sendiri; hubungan many-to-many proyek dan skill menggunakan tabel pivot.

```mermaid
erDiagram
    PROJECTS ||--o{ PROJECT_SKILL : includes
    SKILLS ||--o{ PROJECT_SKILL : assigned_to
    PROFILES {
        string full_name
        string headline
        text bio
        string photo_url
        string cv_url
        string email
        string phone
        string location
        string github_url
        string linkedin_url
        string instagram_url
    }
    SKILLS {
        string name
        enum category
        enum level
        string icon
    }
    PROJECTS {
        string title
        string slug UK
        string summary
        text description
        string thumbnail_url
        string demo_url
        string github_url
        boolean is_featured
    }
    PROJECT_SKILL {
        foreignId project_id FK
        foreignId skill_id FK
    }
    EXPERIENCES {
        string title
        string organization
        enum type
        date start_date
        date end_date
        boolean is_current
        text description
    }
    CERTIFICATES {
        string title
        string issuer
        date issued_date
        string credential_url
        text description
    }
    MESSAGES {
        string sender_name
        string sender_email
        string subject
        text body
        boolean is_read
    }
```

Kategori skill (`Frontend`, `Backend`, `Database`, `Tools`), tingkat skill (`Beginner`, `Intermediate`, `Advanced`), dan jenis pengalaman (`Pendidikan`, `Organisasi`, `Magang`, `Kerja`) dibatasi enum. `projects.slug` unik; kedua foreign key pada `project_skill` memakai cascade delete dan pasangan project/skill unik.

Relasi Eloquent tersedia pada `Project::skills()` dan `Skill::projects()`. `Message` menggunakan `$fillable` terbatas pada nama, email, subjek, dan isi pesan agar field status baca tidak dapat diisi dari input publik. Model data portofolio lainnya memakai `$guarded = ['id']`.

Seeder `PortfolioSeeder` memasukkan satu profil, tujuh skill, tiga proyek beserta relasi skill, dua pengalaman, dan dua sertifikat. Seeder menggunakan `updateOrCreate()` dan `sync()`, sehingga dapat dijalankan kembali tanpa menggandakan record atau pivot.

```bash
php artisan migrate:fresh --seed
php artisan migrate:status
php artisan tinker
```

Contoh pemeriksaan relasi di Tinker:

```php
$project = App\Models\Project::with('skills')->first();
$project->skills->pluck('name');
App\Models\Skill::first()->projects->pluck('title');
```

Untuk bukti tugas, ambil screenshot struktur/isi tabel dari phpMyAdmin atau TablePlus dan hasil pemeriksaan relasi dari Tinker setelah menjalankan database lokal. Screenshot database dan Tinker Latihan 4B belum disertakan dalam repository.

## Latihan 6 - Integrasi Fetch API

Halaman latihan tersedia di `/` dan memuat keahlian, proyek, sertifikat, profil GitHub, pencarian proyek dengan debounce, serta formulir kontak secara dinamis menggunakan Vanilla JavaScript `fetch()` dan `async/await`.

### Endpoint latihan

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| `GET` | `/api/skills` | Daftar keahlian |
| `GET` | `/api/projects` | Daftar proyek |
| `GET` | `/api/certificates` | Daftar sertifikat |
| `POST` | `/api/portfolio/messages` | Kirim pesan kontak |

### Menjalankan latihan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000/`. Pastikan MySQL aktif sebelum menjalankan migration dan seeder.

### Bukti pengujian

Tambahkan tiga tangkapan layar berikut ke folder `docs/screenshots/` dan tampilkan di README:

1. Skeleton loading saat throttling network.
2. Pesan validasi HTTP 422 beserta tab Network.
3. Toast sukses HTTP 201 setelah pesan dikirim.
4. Bukti respons viewport 375px tanpa scroll horizontal.

## Latihan 7 - Panel Admin CRUD Sanctum

Panel login tersedia di `/admin/login` dan dashboard CRUD tersedia di `/admin/dashboard`.

Akun bawaan:

- Email: `admin@demo.com`
- Password: `password123`

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

Endpoint yang dilindungi bearer token:

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| `POST` | `/api/login` | Login dan terbitkan token Sanctum |
| `POST` | `/api/logout` | Cabut token aktif |
| `GET` | `/api/me` | Ambil profil pengguna login |
| `GET` | `/api/admin/projects` | Ambil seluruh proyek |
| `POST` | `/api/admin/projects` | Tambah proyek |
| `GET` | `/api/admin/projects/{id}` | Ambil detail proyek |
| `PUT` | `/api/admin/projects/{id}` | Perbarui proyek |
| `DELETE` | `/api/admin/projects/{id}` | Hapus proyek |
