# Mini App - Artikel & Feedback (CodeIgniter 4)

## Persyaratan Sistem

- PHP 8.1 atau lebih baru
- Composer
- PostgreSQL

## Cara Menjalankan Project di Local

1. **Clone Repository**
   Buka terminal dan jalankan perintah ini:

   ```bash
   git clone <URL_GITHUB_REPO_INI>
   cd nama-folder-repo
   ```

2. **Install Dependencies**
   Jalankan perintah ini untuk mengunduh semua library yang dibutuhkan (folder vendor):

   ```bash
   composer install
   ```

3. **Konfigurasi Database**
   - Buat database baru di PostgreSQL (misal: `ci_mini_app`).
   - Jalankan query yang ada di dalam file `database.sql` untuk membuat tabel `articles` dan `feedbacks`.
   - Di dalam folder project, _copy_ file `env` menjadi `.env`.
   - Buka file `.env`, hilangkan tanda `#` pada bagian database dan sesuaikan nilainya:
     ```env
     database.default.hostname = localhost
     database.default.database = ci_mini_article_app
     database.default.username = postgres
     database.default.password = password_anda (kosongkan jika default)
     database.default.DBDriver = Postgre
     database.default.port     = 5432
     database.default.charset  = utf8
     ```

4. **Jalankan Server**
   Ketik perintah ini di terminal untuk menyalakan server lokal:
   ```bash
   php spark serve
   ```
   Aplikasi kini bisa diakses melalui browser di alamat `http://localhost:8080`
