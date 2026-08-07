# Rancangan Migrasi "Blogspot_" ke Laravel 13

> Dokumen pemetaan (mapping) seluruh file aplikasi blog PHP polos (mysqli)
> menjadi arsitektur framework **Laravel 13**.
>
> **Versi target:** Laravel 13.0 (rilis 17 Maret 2026, butuh **PHP 8.3+**)
> **Status:** Rancangan / blue print — belum implementasi.

---

## 1. Ringkasan

Aplikasi saat ini adalah blog CRUD sederhana (PHP native + mysqli) dengan 2 entitas:

- **Postingan** (`posts`) — title, category_id, content
- **Kategori** (`categories`) — name, slug

Halaman publik: home (hero + 3 postingan terbaru), daftar semua postingan, detail artikel.
Halaman manajemen: kelola kategori, daftar/CRUD postingan (tanpa autentikasi).

Rancangan ini memetakan setiap file PHP native ke komponen Laravel 13
(Controller, Model, Migration, Route, View Blade, FormRequest) satu-per-satu.

---

## 2. Arsitektur Saat Ini (sebelum migrasi)

```
Blogspot_/
├── index.php                 → home (hero + 3 postingan terbaru)
├── posts.php                 → daftar semua postingan (publik)
├── config/
│   └── database.php          → koneksi mysqli manual
├── layout/
│   ├── header.php            → HTML head + CSS inline + navbar
│   └── footer.php            → penutup layout
├── posts/
│   ├── index.php             → daftar postingan (admin)
│   ├── create.php            → form tambah postingan
│   ├── store.php             → proses simpan (POST)
│   ├── edit.php              → form edit postingan
│   ├── update.php            → proses update (POST)
│   ├── delete.php            → proses hapus (GET)
│   └── read.php              → detail artikel
└── categories/
    ├── index.php             → list + form tambah kategori (satu halaman)
    └── delete.php            → proses hapus kategori
```

**Kelemahan yang diperbaiki oleh Laravel:**
- Tidak ada autentikasi → Laravel siapkan auth (Laravel Breeze/Jetstream).
- Tidak ada validasi server-side → `FormRequest`.
- Query SQL mentah (raw SQL) → Eloquent ORM + Query Builder.
- CSS inline di header → file `resources/css/app.css` + Vite.
- URL manual (`posts/delete.php?id=...` pakai GET) → route DELETE `POST`.
- Tidak ada CSRF protection → middleware `web` + `@csrf`.
- Tidak ada pagination → `->paginate()` bawaan Laravel 13 (default 25/bulan).

---

## 3. Mapping File → Komponen Laravel 13

| File Asli (PHP Native) | Fungsi | Komponen Laravel 13 |
|---|---|---|
| `index.php` | Halaman home, hero + 3 postingan terbaru | `HomeController@index` → `resources/views/home.blade.php` |
| `posts.php` | Daftar semua postingan (publik) | `PostController@index` → `resources/views/posts/index.blade.php` |
| `posts/read.php` | Detail artikel | `PostController@show` → `resources/views/posts/show.blade.php` |
| `posts/index.php` | Daftar postingan (admin) | `PostController@adminIndex` → `resources/views/admin/posts/index.blade.php` |
| `posts/create.php` | Form tambah postingan | `PostController@create` → `resources/views/admin/posts/create.blade.php` |
| `posts/store.php` | Proses simpan (POST) | `PostController@store` |
| `posts/edit.php` | Form edit postingan | `PostController@edit` → `resources/views/admin/posts/edit.blade.php` |
| `posts/update.php` | Proses update (POST) | `PostController@update` |
| `posts/delete.php` | Proses hapus | `PostController@destroy` |
| `categories/index.php` | List + form tambah kategori | `CategoryController@index` + `@store` → `resources/views/admin/categories/index.blade.php` |
| `categories/delete.php` | Hapus kategori | `CategoryController@destroy` |
| `config/database.php` | Koneksi mysqli | `.env` (DB_*) + `config/database.php` (default Laravel) |
| `layout/header.php` | HTML head + CSS + navbar | `resources/views/layouts/header.blade.php` + `resources/css/app.css` |
| `layout/footer.php` | Footer | `resources/views/layouts/footer.blade.php` |
| `README.md` | Dokumentasi | `README.md` (diperbarui) |
| — (tidak ada) | Validasi input | `app/Http/Requests/PostRequest.php`, `CategoryRequest.php` |
| — (tidak ada) | Skema database | `database/migrations/*` |
| — (tidak ada) | Model | `app/Models/Post.php`, `app/Models/Category.php` |
| — (tidak ada) | Data awal | `database/seeders/*` |

---

## 4. Struktur Direktori Laravel 13 (hasil akhir)

```
blogspot-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── PostController.php
│   │   │   └── CategoryController.php
│   │   └── Requests/
│   │       ├── PostRequest.php
│   │       └── CategoryRequest.php
│   └── Models/
│       ├── Post.php
│       └── Category.php
├── bootstrap/
├── config/
│   └── database.php          # default, baca dari .env
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_categories_table.php
│   │   ├── 0001_01_01_000001_create_posts_table.php
│   │   └── 0001_01_01_000002_create_users_table.php   # default auth
│   └── seeders/
│       ├── CategorySeeder.php
│       └── PostSeeder.php
├── public/
│   └── index.php             # front controller (otomatis)
├── resources/
│   ├── css/app.css           # CSS lama dipindah ke sini + Tailwind
│   └── views/
│       ├── home.blade.php
│       ├── posts/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── admin/
│       │   ├── posts/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   └── edit.blade.php
│       │   └── categories/
│       │       └── index.blade.php
│       └── layouts/
│           ├── header.blade.php
│           ├── footer.blade.php
│           └── app.blade.php        # (opsional) master layout
├── routes/
│   └── web.php               # semua route
└── .env                      # DB_HOST, DB_DATABASE=blogspot, dll
```

---

## 5. Database (Migrations + Model)

### 5.1 Skema tabel (persis seperti DB `blogspot` sekarang)

| Kolom | Tipe (sekarang) | Tipe (migration Laravel) |
|---|---|---|
| `categories.id` | int (AUTO_INCREMENT) | `$table->id()` |
| `categories.name` | varchar | `$table->string('name')` |
| `categories.slug` | varchar | `$table->string('slug')->unique()` |
| `categories` timestamps | — | `$table->timestamps()` |
| `posts.id` | int (AUTO_INCREMENT) | `$table->id()` |
| `posts.title` | varchar | `$table->string('title')` |
| `posts.category_id` | int (FK) | `$table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete()` |
| `posts.content` | text | `$table->text('content')` |
| `posts` timestamps | — | `$table->timestamps()` |

> Catatan: tabel asli tidak punya `created_at`/`updated_at`. Migration di atas
> menambahkannya (recommended di Laravel). Jika ingin mempertahankan perilaku
> lama persis, cukup hapus `$table->timestamps()`.

### 5.2 Contoh migration `posts`

```php
// database/migrations/xxxx_create_posts_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('category_id')->nullable()
                  ->constrained('categories')->cascadeOnDelete();
            $table->text('content');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
```

### 5.3 Model `Post`

```php
// app/Models/Post.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'category_id', 'content'];

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
```

### 5.4 Model `Category`

```php
// app/Models/Category.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    public function posts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Post::class);
    }

    protected static function booted(): void
    {
        // menggantikan logika slug manual di categories/index.php
        static::creating(fn ($category) => $category->slug = Str::slug($category->name));
    }
}
```

> Slug otomatis dibuat via `Str::slug()` — menggantikan
> `strtolower(str_replace(' ', '-', $name))` pada kode asli.

---

## 6. Routes (`routes/web.php`)

```php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Publik
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Admin (grup dengan middleware auth)
Route::middleware('auth')->group(function () {
    Route::get('/admin', [PostController::class, 'adminIndex'])->name('admin.index');
    Route::resource('/admin/posts', PostController::class)->except(['index', 'show']);
    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});
```

### 6.1 Tabel pemetaan URL asli → URL Laravel

| URL Asli | URL Laravel | Method | Aksi |
|---|---|---|---|
| `/index.php` | `/` | GET | `HomeController@index` |
| `/posts.php` | `/posts` | GET | `PostController@index` |
| `/posts/read.php?id=1` | `/posts/1` | GET | `PostController@show` |
| `/posts/index.php` | `/admin` | GET | `PostController@adminIndex` |
| `/posts/create.php` | `/admin/posts/create` | GET | `PostController@create` |
| `/posts/store.php` | `/admin/posts` | POST | `PostController@store` |
| `/posts/edit.php?id=1` | `/admin/posts/1/edit` | GET | `PostController@edit` |
| `/posts/update.php` | `/admin/posts/1` | PUT/PATCH | `PostController@update` |
| `/posts/delete.php?id=1` | `/admin/posts/1` | DELETE | `PostController@destroy` |
| `/categories/index.php` | `/admin/categories` | GET + POST | `CategoryController@index` / `@store` |
| `/categories/delete.php?id=1` | `/admin/categories/1` | DELETE | `CategoryController@destroy` |

> Perbedaan penting: hapus yang tadinya **GET** (rentan terhadap CSRF / bot)
> menjadi **DELETE** via form POST — praktik aman Laravel.

---

## 7. Controller & Logika (per method)

### 7.1 `HomeController`

| Method | Sumber | Logika baru |
|---|---|---|
| `index` | `index.php` | `Post::with('category')->latest()->take(3)->get()` |

```php
public function index()
{
    $posts = Post::with('category')->latest()->take(3)->get();
    return view('home', compact('posts'));
}
```

### 7.2 `PostController`

| Method | Sumber | Logika baru |
|---|---|---|
| `index` | `posts.php` | `Post::with('category')->latest()->paginate()` |
| `show` | `posts/read.php` | `Post::with('category')->findOrFail($post)` |
| `adminIndex` | `posts/index.php` | sama seperti `index` tapi view admin |
| `create` | `posts/create.php` | `Category::orderBy('name')->get()` untuk dropdown |
| `store` | `posts/store.php` | validasi via `PostRequest` + `Post::create(...)` |
| `edit` | `posts/edit.php` | `findOrFail` + kirim daftar kategori |
| `update` | `posts/update.php` | validasi + `$post->update(...)` |
| `destroy` | `posts/delete.php` | `$post->delete()` + redirect |

```php
// contoh store
public function store(PostRequest $request)
{
    Post::create($request->validated());
    return redirect()->route('admin.index')
        ->with('success', 'Postingan berhasil disimpan.');
}
```

### 7.3 `CategoryController`

| Method | Sumber | Logika baru |
|---|---|---|
| `index` | `categories/index.php` | list `Category::latest()->get()` + form tambah |
| `store` | `categories/index.php` (POST) | validasi + `Category::create()` |
| `destroy` | `categories/delete.php` | `$category->delete()` + redirect |

---

## 8. Validasi (`FormRequest`)

### 8.1 `PostRequest`

```php
// app/Http/Requests/PostRequest.php
public function rules(): array
{
    return [
        'title'       => ['required', 'string', 'max:255'],
        'category_id' => ['nullable', 'exists:categories,id'],
        'content'     => ['required', 'string'],
    ];
}
```

### 8.2 `CategoryRequest`

```php
public function rules(): array
{
    return ['name' => ['required', 'string', 'max:255', 'unique:categories,name']];
}
```

---

## 9. View Blade (mapping layout)

| File asli | Blade hasil | Isi |
|---|---|---|
| `layout/header.php` | `layouts/header.blade.php` | `<head>`, `<style>` dipindah ke `app.css`, `<nav>` |
| `layout/footer.php` | `layouts/footer.blade.php` | penutup `</div>` + `<footer>` + tahun |
| `index.php` (body) | `home.blade.php` | hero + grid 3 kartu |
| `posts.php` (body) | `posts/index.blade.php` | judul + toolbar + tabel |
| `posts/read.php` (body) | `posts/show.blade.php` | judul + `.article` + tombol |
| `posts/index.php` (body) | `admin/posts/index.blade.php` | tabel admin |
| `posts/create.php` | `admin/posts/create.blade.php` | form tambah |
| `posts/edit.php` | `admin/posts/edit.blade.php` | form edit |
| `categories/index.php` | `admin/categories/index.blade.php` | kolom form + kolom tabel |

Perubahan sintaks penting saat memindahkan ke Blade:

| PHP Native | Blade |
|---|---|
| `<?= htmlspecialchars($row['title']); ?>` | `{{ $post->title }}` |
| `<?php while (...): ?> ... <?php endwhile; ?>` | `@foreach ($posts as $post) ... @endforeach` |
| `<?php if ($result->num_rows == 0): ?>` | `@forelse ... @empty ... @endforelse` |
| `include 'layout/header.php'` | `@include('layouts.header')` |
| `<?= $row['category_name'] ?? 'Umum'; ?>` | `{{ $post->category?->name ?? 'Umum' }}` |

Contoh kartu home (dari `index.php`):

```blade
{{-- resources/views/home.blade.php --}}
@forelse ($posts as $post)
    <div class="grid-3">
        @foreach ($posts as $post)
        <a href="{{ route('posts.show', $post) }}" class="card">
            <div class="card-img">{{ $loop->iteration }}</div>
            <div class="card-body">
                <div class="badge">{{ $post->category?->name ?? 'Umum' }}</div>
                <h3>{{ $post->title }}</h3>
                <p>{{ Str::limit($post->content, 90) }}...</p>
            </div>
            <div class="card-foot">Baca Selengkapnya &rarr;</div>
        </a>
        @endforeach
    </div>
@empty
    <p style="color:#aeaeb2; text-align:center; padding:40px;">
        Belum ada postingan. <a href="{{ route('posts.create') }}">Tulis sekarang &rarr;</a>
    </p>
@endforelse
```

CSS inline `layout/header.php` dipindah utuh ke `resources/css/app.css`
(dan bisa dikompilasi dengan Vite / Tailwind).

---

## 10. Migrasi Data

Untuk memindahkan data lama dari database `blogspot` (mysqli) ke Laravel:

1. Buat database baru atau pakai database `blogspot` yang sama.
2. Atur `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=blogspot
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan migration: `php artisan migrate`
4. (Opsional) import data lama via `database/seeders` atau SQL dump
   lalu `php artisan db:seed`.

```bash
php artisan migrate:fresh --seed
```

---

## 11. Langkah Instalasi Laravel 13

```bash
# 1. Pastikan PHP 8.3+
php -v

# 2. Buat proyek baru
composer create-project laravel/laravel blogspot-laravel "^13.0"
# atau
laravel new blogspot-laravel

# 3. Masuk direktori
cd blogspot-laravel

# 4. Buat model + migration + controller
php artisan make:model Post -m
php artisan make:model Category -m
php artisan make:controller PostController
php artisan make:controller CategoryController
php artisan make:controller HomeController
php artisan make:request PostRequest
php artisan make:request CategoryRequest

# 5. Jalankan migration
php artisan migrate

# 6. Jalankan dev server
php artisan serve   # http://127.0.0.1:8000
```

---

## 12. Catatan Khusus Laravel 13

- **Minimum PHP 8.3** (didukung 8.3 – 8.5). Cek dulu versi PHP di server.
- Rilis 13.0 (17 Maret 2026) relatif minim breaking change dari Laravel 12.
- Pagination default berubah jadi **25 per halaman** (sebelumnya 15).
- Koneksi MySQL didefinisikan lewat `.env`, bukan hardcode seperti `config/database.php` lama.
- Auth belum ada di aplikasi asli → direkomendasikan pasang **Laravel Breeze**:
  ```bash
  composer require laravel/breeze --dev
  php artisan breeze:install blade
  npm install && npm run build
  ```
  Lalu proteksi route admin dengan `->middleware('auth')`.

---

## 13. Fitur-fitur yang Bisa Ditingkatkan (opsional)

- Autentikasi + otorisasi admin (Breeze).
- Upload gambar/thumbnail postingan (Storage + `intervention/image`).
- Slug untuk postingan (seperti kategori).
- Pagination halaman daftar postingan.
- Search/filter postingan.
- Halaman kategori publik (`/categories/{slug}`).
- Test (Pest/PHPUnit) untuk CRUD posts & categories.

---

## 14. Checklist Migrasi

- [ ] Buat proyek Laravel 13 (`composer create-project`)
- [ ] Salin CSS `layout/header.php` → `resources/css/app.css`
- [ ] Buat migration `categories` & `posts`
- [ ] Buat model `Post`, `Category` + relasi
- [ ] Buat `HomeController`, `PostController`, `CategoryController`
- [ ] Buat `PostRequest`, `CategoryRequest`
- [ ] Definisikan semua route di `routes/web.php`
- [ ] Buat view Blade (home, posts index/show, admin posts, admin categories)
- [ ] Migrasi data DB `blogspot` lama
- [ ] Pasang auth (Breeze) & proteksi route admin
- [ ] Uji manual semua alur: lihat, tambah, edit, hapus

