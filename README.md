# BloxFinder

BloxFinder adalah website rekomendasi game Roblox berbasis Laravel. Website ini membantu user mencari game berdasarkan mood, genre, difficulty, dan play style. Data game tidak berasal dari seeder dummy, melainkan dikelola oleh admin melalui dashboard.

## Catatan

- BloxFinder adalah fan-made Roblox game finder.
- BloxFinder bukan website resmi Roblox.
- Data game dikelola oleh admin melalui dashboard.
- Tidak ada data game dummy di seeder.

## Fitur User

- Melihat homepage dan featured games.
- Melihat daftar game dengan search dan filter.
- Melihat detail game, rating, views, review, genre, mood, dan tombol Roblox URL.
- Register, login, dan logout.
- Menulis satu review per game.
- Edit dan hapus review milik sendiri.
- Menyimpan dan menghapus game favorit.
- Menggunakan Game Finder berdasarkan mood, genre, difficulty, dan play style.

## Fitur Admin

- Login sebagai admin.
- Melihat dashboard statistik.
- CRUD genres.
- CRUD moods.
- CRUD games, termasuk upload thumbnail image maksimal 2MB.
- Menghapus review yang tidak pantas.
- Melihat total games, genres, moods, users, reviews, favorites, top games by views, top games by rating, dan review terbaru.

## Teknologi

- Laravel 10
- PHP 8.1+
- MySQL
- Blade Template
- Bootstrap 5
- CSS custom di `public/css/bloxfinder.css`
- Laravel Eloquent ORM
- Laravel session auth sederhana

## Cara Install

```bash
composer install
npm install
```

Jika dependency frontend tidak digunakan untuk build asset custom, website tetap bisa berjalan karena Bootstrap dimuat dari CDN.

## Setup `.env`

Salin file env:

```bash
copy .env.example .env
```

Atur konfigurasi utama:

```env
APP_NAME=BloxFinder
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bloxfinder
DB_USERNAME=root
DB_PASSWORD=
```

Generate app key:

```bash
php artisan key:generate
```

Pastikan database MySQL `bloxfinder` sudah dibuat.

## Migrasi Database

```bash
php artisan migrate
```

Untuk reset total database:

```bash
php artisan migrate:fresh --seed
```

## Seeder

Seeder menjalankan data awal:

- `GenreSeeder`
- `MoodSeeder`
- `AdminSeeder`

Jalankan:

```bash
php artisan db:seed
```

Seeder tidak membuat game, review, atau favorite palsu.

## Storage Link

Thumbnail game admin disimpan di disk public. Jalankan:

```bash
php artisan storage:link
```

Jika link sudah ada, tidak perlu dibuat ulang.

## Menjalankan Website

```bash
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

## Akun Admin Default

```text
Email: admin@bloxfinder.test
Password: password
Role: admin
```

## Cara Admin Menambahkan Data Game

1. Login dengan akun admin.
2. Buka `/admin/dashboard`.
3. Pastikan genre dan mood sudah tersedia.
4. Buka `/admin/games`.
5. Klik `Tambah Game`.
6. Isi title, slug, genre, difficulty, play style, description, thumbnail, Roblox URL, min age, featured, dan mood.
7. Simpan.
8. Game akan tampil di halaman `/games`, detail game, homepage jika featured, dan hasil Game Finder jika cocok.

## Route Penting

```text
/                  Homepage
/games             Daftar game
/games/{slug}      Detail game
/finder            Game Finder
/favorites         Favorite user, login required
/dashboard         Dashboard user, login required
/admin/dashboard   Dashboard admin
/admin/games       CRUD game admin
/admin/genres      CRUD genre admin
/admin/moods       CRUD mood admin
/admin/reviews     Moderasi review admin
```

## Keamanan dan Stabilitas

- Route admin memakai middleware `auth` dan `admin`.
- User biasa tidak bisa mengakses `/admin`.
- User belum login tidak bisa review atau favorite.
- User hanya bisa edit/hapus review miliknya sendiri.
- Satu user hanya bisa membuat satu review per game.
- Satu user tidak bisa favorite game yang sama dua kali.
- Slug genre, mood, dan game divalidasi unique.
- Thumbnail hanya menerima file image maksimal 2MB.
- File thumbnail lama dihapus saat update/delete.
- Halaman tetap aman saat belum ada data game.
