# 13 - Laravel Simple App (Daftar Tugas)

Aplikasi to-do kecil untuk belajar dasar Laravel 13 dengan database SQLite.

## Menjalankan

Butuh PHP 8.3+ (ekstensi `pdo_sqlite`, `mbstring`) dan Composer.

```powershell
composer install
# Hanya setelah clone (file .env belum ada):
copy .env.example .env
php artisan key:generate
php artisan migrate        # jawab "yes" jika diminta membuat file database
php artisan serve          # buka http://127.0.0.1:8000
```

Tes: `php artisan test`

## Alur request (MVC)

Browser -> Route -> Controller -> Model -> View

| Bagian | File | Tugas |
|---|---|---|
| Route | `routes/web.php` | Menghubungkan URL ke method controller |
| Controller | `app/Http/Controllers/TaskController.php` | Validasi input, panggil model, pilih view |
| Model | `app/Models/Task.php` | Membaca dan menulis tabel `tasks` (Eloquent) |
| Migration | `database/migrations/*_create_tasks_table.php` | Struktur tabel |
| View | `resources/views/tasks.blade.php` | HTML dengan Blade |
| Test | `tests/Feature/TaskTest.php` | Memeriksa tambah, selesai, hapus, dan validasi |

| Method | URL | Method controller |
|---|---|---|
| GET | `/` | `index` |
| POST | `/tasks` | `store` |
| PATCH | `/tasks/{task}` | `update` (tandai selesai / batal) |
| DELETE | `/tasks/{task}` | `destroy` |

## Hal yang bisa dipelajari

- `@csrf` melindungi form dari request palsu.
- `@method('PATCH')` / `@method('DELETE')`: form HTML hanya mendukung GET dan POST.
- `update(Task $task)`: route model binding, Laravel mencari data berdasarkan ID dan memberi 404 jika tidak ada.
- `{{ }}` meng-escape output sehingga aman dari XSS.
- `#[Fillable]` membatasi kolom yang boleh diisi massal.

Daftar route lengkap: `php artisan route:list`

## Dokumentasi

![alt text](screenshots/image.png)

![alt text](screenshots/image-1.png)
