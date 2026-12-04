# Dokumentasi Aplikasi

![alt text](image.png)

![alt text](image-1.png)

![alt text](image-2.png)

![alt text](image-3.png)

![alt text](image-4.png)

![alt text](image-5.png)

# CodeIgniter 4 dan MVC pada Project "Kopi Kita"

Kopi Kita adalah aplikasi web katalog kedai kopi yang dibuat dengan **CodeIgniter 4** dan database **SQLite**. Dokumen ini menjelaskan framework tersebut dan penerapan pola **MVC** di project ini.

## 1. Apa itu CodeIgniter?

CodeIgniter adalah framework PHP untuk membangun aplikasi web. Framework menyediakan struktur dan fitur dasar, sehingga kita tidak perlu menulisnya dari nol.

| Fitur | Kegunaan | Dipakai di |
|---|---|---|
| Routing | Menentukan URL dijalankan oleh method yang mana | `app/Config/Routes.php` |
| Model | Membaca dan menulis database | `app/Models/` |
| View dan layout | Membuat tampilan HTML | `app/Views/` |
| Validation | Memeriksa input form | `Auth.php`, `Contact.php` |
| Session | Mengingat user yang sedang login | `Auth.php` |
| Filter CSRF | Menolak form palsu dari situs lain | `app/Config/Filters.php` |
| Migration dan Seeder | Membuat tabel dan mengisi data awal | `app/Database/` |
| Spark | Perintah terminal (`php spark ...`) | file `spark` |

## 2. Apa itu MVC?

MVC (Model, View, Controller) memisahkan kode berdasarkan tugasnya.

| Bagian | Tugas | Contoh di project ini |
|---|---|---|
| **Model** | Mengurus data | `ProductModel`, `UserModel`, `MessageModel` |
| **View** | Menampilkan data | `pages/menu.php`, `auth/login.php` |
| **Controller** | Menerima request, mengambil data lewat Model, lalu memilih View | `Pages`, `Auth`, `Contact` |

Manfaatnya: perubahan tampilan tidak mengganggu kode database, kode lebih mudah dicari, dan pekerjaan lebih mudah dibagi dalam tim.

```mermaid
flowchart LR
    B[Browser] -->|request| I[public/index.php]
    I --> F[Filter CSRF]
    F --> R[Routes]
    R --> C[Controller]
    C <--> M[Model]
    M <--> D[(SQLite)]
    C --> V[View]
    V -->|HTML| B
```

## 3. Struktur folder

```
09-CodeIgniter/
├── app/
│   ├── Config/          Routes.php, Filters.php
│   ├── Controllers/     Pages.php, Auth.php, Contact.php
│   ├── Models/          UserModel.php, ProductModel.php, MessageModel.php
│   ├── Views/
│   │   ├── layouts/     main.php (kerangka semua halaman)
│   │   ├── pages/       home, menu, about, cart, contact
│   │   ├── auth/        login, register
│   │   └── partials/    product_card, errors (potongan yang dipakai ulang)
│   └── Database/        Migrations/ dan Seeds/
├── public/              index.php (pintu masuk), css/, js/
├── writable/            file database, session, log
├── vendor/              kode framework (hasil Composer)
└── .env                 konfigurasi lokal
```

## 4. Routing

Route menghubungkan URL dengan method di Controller.

| Method | URL | Controller::method | Fungsi |
|---|---|---|---|
| GET | `/` | `Pages::home` | Beranda |
| GET | `/menu/(:segment)` | `Pages::menu` | Menu per kategori: `coffee`, `non-coffee`, `pastry` |
| GET | `/about` | `Pages::about` | Tentang kami |
| GET | `/cart` | `Pages::cart` | Keranjang |
| GET | `/contact` | `Pages::contact` | Form kontak |
| POST | `/contact` | `Contact::submit` | Menyimpan pesan |
| GET | `/login` | `Auth::loginForm` | Form masuk |
| POST | `/login` | `Auth::login` | Proses masuk |
| GET | `/register` | `Auth::registerForm` | Form daftar |
| POST | `/register` | `Auth::register` | Proses daftar |
| POST | `/logout` | `Auth::logout` | Keluar |

**GET** dipakai untuk menampilkan halaman, **POST** untuk mengirim data.

## 5. Contoh alur MVC: membuka `/menu/coffee`

**1. Route** (`app/Config/Routes.php`)

```php
$routes->get('menu/(:segment)', 'Pages::menu/$1');
```

`(:segment)` menangkap kata `coffee` dan mengirimnya sebagai parameter.

**2. Controller** (`app/Controllers/Pages.php`)

```php
public function menu(string $slug): string
{
    if (! isset(self::CATEGORIES[$slug])) {
        throw PageNotFoundException::forPageNotFound();   // kategori tidak ada: 404
    }

    return view('pages/menu', [
        'title'    => self::CATEGORIES[$slug],
        'products' => (new ProductModel())->where('category', $slug)->findAll(),
    ]);
}
```

**3. Model** (`app/Models/ProductModel.php`)

```php
class ProductModel extends Model
{
    protected $table         = 'products';
    protected $returnType    = 'array';
    protected $allowedFields = ['category', 'name', 'description', 'price', 'icon'];
}
```

Method `where()` dan `findAll()` diwarisi dari class `Model`, jadi query SQL tidak perlu ditulis manual.

**4. View** (`app/Views/pages/menu.php`, disederhanakan)

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1>Menu <?= esc($title) ?></h1>
<?php foreach ($products as $p): ?>
    <?= view('partials/product_card', ['p' => $p]) ?>
<?php endforeach ?>
<?= $this->endSection() ?>
```

Isi section `content` disisipkan ke `layouts/main.php` pada baris `renderSection('content')`. Fungsi `esc()` mencegah data dijalankan sebagai kode HTML atau JavaScript (XSS).

## 6. Alur form: registrasi

1. `GET /register` menampilkan form. `csrf_field()` menambahkan token rahasia tersembunyi.
2. `POST /register` diperiksa filter CSRF. Token yang salah akan ditolak.
3. `Auth::register` memvalidasi input:

   ```php
   'email'    => 'required|valid_email|max_length[255]|is_unique[users.email]',
   'password' => 'required|min_length[6]',
   ```

4. Jika gagal, user dikembalikan ke form beserta pesan error. `old()` mengisi ulang kolom (password tidak diisi ulang).
5. Jika lolos, `UserModel` menyimpan data. Sebelum disimpan, `hashPassword` mengubah password menjadi hash.
6. Session dibuat dan user diarahkan ke beranda.

Saat login, password dicocokkan dengan `password_verify()`.

## 7. Database

| Tabel | Kolom | Isi |
|---|---|---|
| `users` | id, name, email (unik), password, created_at, updated_at | Akun |
| `products` | id, category, name, description, price, icon | Menu |
| `messages` | id, name, email, whatsapp, topic, message, created_at | Pesan dari form kontak |

- **Migration** mendefinisikan struktur tabel dalam kode PHP.
- **Seeder** (`ProductSeeder`) mengisi 10 menu awal. Menjalankannya lagi akan mengosongkan tabel `products` lalu mengisinya ulang.

## 8. Keranjang belanja

Keranjang berjalan sepenuhnya di browser (`public/js/cart.js`) dan disimpan di `localStorage`. Bagian ini tidak melewati MVC dan tidak tersimpan di database. Jika nanti dibuat checkout, harga harus diambil ulang dari database karena data di browser bisa diubah user.

## 9. Cara menjalankan

Kebutuhan: PHP 8.2 atau lebih baru (ekstensi `intl`, `mbstring`, `sqlite3`) dan Composer.

Lalu jalankan:

```powershell
composer install
php spark migrate
php spark db:seed ProductSeeder
php spark serve
```

## 10. Dokumentasi Auth (Latihan Pertemuan 11)

Percobaan Register

![alt text](image-6.png)

Tabel SQLite

![alt text](image-7.png)

Alur registrasi sudah dijelaskan pada [poin 6](## 6. Alur form: registrasi), password tidak disimpan menjadi plain text. Data at rest diamankan menggunakan enkripsi.

## 11. CRUD Admin (Latihan Pertemuan 12)

### Fitur Kelola Produk

![alt text](image-8.png)

### Operasi Create Product
![alt text](image-9.png)

### Operasi Update Product

ubah harga cappuccino dari 25.000 menjadi 20.000

![alt text](image-10.png)

### Operasi Delete Product

![alt text](image-11.png)

Hapus Cappuccino

![alt text](image-12.png)
