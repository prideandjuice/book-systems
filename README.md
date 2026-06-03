# Book Collection System

Aplikasi web untuk manajemen dan kurasi koleksi buku digital, dibangun menggunakan Laravel 12 dengan integrasi object storage S3/MinIO untuk penyimpanan gambar sampul buku.

## Tech Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Database**: MySQL
- **Object Storage**: AWS S3 / MinIO (driver S3 native Laravel)
- **Frontend**: Laravel Blade + Bootstrap 5

## Fitur

- CRUD buku (tambah, lihat, edit, hapus)
- Upload gambar sampul ke object storage S3
- Pencarian buku berdasarkan judul atau penulis
- Filter berdasarkan kategori dan tahun terbit
- Pagination dengan query string yang dipertahankan
- Hapus otomatis file gambar dari S3 saat buku dihapus atau cover diganti

## Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/book-system.git
cd book-system
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi berikut:

```env
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_collection
DB_USERNAME=root
DB_PASSWORD=

AWS_ACCESS_KEY_ID=your_access_key
AWS_SECRET_ACCESS_KEY=your_secret_key
AWS_DEFAULT_REGION=ap-southeast-3
AWS_BUCKET=magang-bsti
AWS_USE_PATH_STYLE_ENDPOINT=true
AWS_URL=https://api-stg.irvan.cloud/magang-bsti/your_nim
AWS_ENDPOINT=https://api-stg.irvan.cloud
```

### 4. Buat Database

Buat database MySQL dengan nama `book_collection`, lalu jalankan migrasi:

```bash
php artisan migrate
```

### 5. Jalankan Seeder

```bash
php artisan db:seed
```

Perintah ini akan mengisi data:

- 7 kategori buku
- 22 data buku fiktif sebagai simulasi data awal

### 6. Build Assets

```bash
npm run build
```

### 7. Jalankan Server Lokal

```bash
php artisan serve
```

Aplikasi dapat diakses di `http://127.0.0.1:8000`.

## Struktur Database

### Tabel `categories`

| Kolom      | Tipe      | Keterangan         |
| ---------- | --------- | ------------------ |
| id         | bigint    | Primary key        |
| name       | varchar   | Nama kategori      |
| slug       | varchar   | Slug unik kategori |
| created_at | timestamp |                    |
| updated_at | timestamp |                    |

### Tabel `books`

| Kolom            | Tipe      | Keterangan                |
| ---------------- | --------- | ------------------------- |
| id               | bigint    | Primary key               |
| category_id      | bigint    | Foreign key ke categories |
| title            | varchar   | Judul buku                |
| author           | varchar   | Nama penulis              |
| publisher        | varchar   | Nama penerbit             |
| publication_year | integer   | Tahun terbit              |
| description      | text      | Deskripsi buku            |
| cover_image_path | varchar   | Path gambar di S3         |
| created_at       | timestamp |                           |
| updated_at       | timestamp |                           |
