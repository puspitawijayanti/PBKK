# Pertemuan 13 · Hello World Laravel

| Identitas | |
|---|---|
| Nama | Puspita Wijayanti Kusuma |
| NRP | 5025241059 |
| Kelas | PBKK C |

**Membuat Halaman Pertama dengan Framework Laravel.** Tugas ini membuat halaman "Hello World" pertama di Laravel dengan alur *route → controller → view*, mengikuti tutorial [Halo Bro: Membuat Halaman Web Pertama dengan Laravel](https://id-laravel.com/post/halo-bro-membuat-halaman-web-pertama-dengan-laravel/). Tutorial aslinya memakai Laravel 4, sedangkan tugas ini memakai Laravel 13, sehingga struktur dan sintaksnya disesuaikan.

| Komponen | Versi |
|---|---|
| Framework | Laravel 13.46 |
| PHP | 8.4 (minimal 8.3) |
| Composer | 2.8 |
| Database | SQLite (bawaan, hanya untuk sesi dan migrasi awal) |
| Template | Blade |

---

## 1. Membuat Proyek dan Menjalankan Aplikasi

```bash
composer create-project laravel/laravel pertemuan-13
cd pertemuan-13
php artisan key:generate
php artisan migrate
php artisan serve --port=8090
```

Aplikasi dibuka di `http://127.0.0.1:8090`. Perintah `key:generate` mengisi `APP_KEY` di `.env`, sedangkan `migrate` membuat tabel `sessions`, `cache`, dan `jobs` di SQLite. Tabel `sessions` dibutuhkan karena `SESSION_DRIVER=database`.

![Halaman awal Laravel](images/01-welcome.png)

*Halaman awal bawaan Laravel di `/`. Halaman ini menandakan instalasi berhasil.*

## 2. Alur Request

```
Browser ──GET /hello──▶ routes/web.php ──▶ WelcomeController@beriSalam ──▶ view('hello') ──▶ HTML
```

Laravel tidak memetakan URL ke controller secara otomatis. Setiap URL harus didaftarkan di `routes/web.php`, lalu diarahkan ke closure atau method controller. Controller hanya mengatur data, sedangkan tampilan ditulis di view.

## 3. Langkah Pengerjaan

### 3.1 Route

File `routes/web.php`:

```php
<?php

use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Hello World
Route::get('/hello', [WelcomeController::class, 'beriSalam']);
```

Route `GET /hello` menjalankan method `beriSalam()` pada `WelcomeController`. Pada Laravel 4, penulisannya `'WelcomeController@beriSalam'` di `app/routes.php`. Laravel modern memakai array `[Class::class, 'method']` di `routes/web.php`.

### 3.2 Controller

Controller dibuat dengan `php artisan make:controller WelcomeController`, lalu diisi di `app/Http/Controllers/WelcomeController.php`:

```php
<?php

namespace App\Http\Controllers;

class WelcomeController extends Controller
{
    public function beriSalam()
    {
        return view('hello', [
            'nama' => 'Puspita Wijayanti Kusuma',
            'nrp' => '5025241059',
            'kelas' => 'PBKK C',
        ]);
    }
}
```

Method `view()` menggantikan `View::make()` pada Laravel 4. Argumen kedua adalah data yang dikirim ke view. Di sini data identitas dikirim dari controller supaya view tidak berisi data yang ditulis langsung.

### 3.3 View

File `resources/views/hello.blade.php`:

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World - Laravel</title>
</head>
<body>
    <h1>Hello World!</h1>
    <p>Halaman pertama Laravel berhasil dijalankan.</p>
    <p>{{ $nama }} &middot; {{ $nrp }} &middot; {{ $kelas }}</p>
</body>
</html>
```

Sintaks `{{ ... }}` menampilkan variabel dari controller, dan Blade otomatis meng-*escape* nilainya sehingga aman dari XSS. Nama file `hello.blade.php` dipanggil dengan `view('hello')`.

## 4. Hasil

![Halaman Hello World](images/02-hello.png)

*Halaman `/hello` menampilkan "Hello World!" beserta identitas yang dikirim dari controller.*

Pengujian lewat HTTP terhadap server lokal:

| URL | Hasil |
|---|---|
| `/` | 200, halaman awal Laravel |
| `/hello` | 200, halaman Hello World |
| `/tidak-ada` | 404, route tidak terdaftar |

![Halaman 404](images/03-404.png)

*URL yang tidak terdaftar di `routes/web.php` menghasilkan 404.*

Daftar route juga bisa dicek lewat Artisan:

```bash
php artisan route:list --path=hello
#  GET|HEAD  hello ..... WelcomeController@beriSalam
```

## 5. Perbedaan dengan Tutorial Laravel 4

| Hal | Laravel 4 (tutorial) | Laravel 13 (tugas ini) |
|---|---|---|
| File route | `app/routes.php` | `routes/web.php` |
| Controller | `app/controllers/`, mewarisi `BaseController` | `app/Http/Controllers/`, mewarisi `Controller` |
| Pemanggilan view | `View::make('halo_juga')` | `view('hello')` |
| File view | `app/views/halo_juga.php` | `resources/views/hello.blade.php` |
| Menjalankan | Apache, URL `localhost/laravel/public/...` | `php artisan serve` |
| Pembuatan controller | Menulis file manual | `php artisan make:controller` |

## 6. Struktur File yang Diubah

```
routes/web.php                              tambah route /hello
app/Http/Controllers/WelcomeController.php  controller baru
resources/views/hello.blade.php             view baru
images/                                     screenshot laporan
```

File lain adalah bawaan `composer create-project`.
