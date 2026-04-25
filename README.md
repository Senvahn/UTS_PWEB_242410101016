# UTS Pemrograman Web Genap 2025/2026
# Wuthering Waves

> Aplikasi web bertema **Wuthering Waves** yang dibangun menggunakan **Laravel 11** dengan arsitektur **MVC murni** tanpa database CRUD dan tanpa starter kit.

---

## Screenshot

![alt text](tampilanlogin.png) 
![alt text](tampilandashboard.png) 
![alt text](tampilandashboard2.png) 
![alt text](tampilanpengelolaan.png) 
![alt text](tampilanpengelolaan2.png) 
![alt text](tampilanpengelolaan3.png) 
![alt text](tampilanprofil.png) 
![alt text](tampilanprofil2.png)

---

## Tentang Web

**Wuthering Waves** adalah sistem manajemen Resonator berbasis web yang terinspirasi dari game RPG *Wuthering Waves* karya Kuro Games.

Tema pengelolaan yang dipilih adalah **manajemen koleksi Resonator** — mulai dari melihat daftar karakter, menampilkan favorit pribadi (Top 3 My Bini HEHE), hingga roster lengkap dengan status setiap karakter.

### Fitur Halaman

| Halaman | Deskripsi |
|---|---|
| **Login** | Form login dengan input Nama dan In-Game Name |
| **Dashboard** | Grid 7 karakter Resonator beserta statistik total, female, dan male |
| **Pengelolaan** | Top 3 my bini  + tabel resonator 7 karakter |
| **Profil** | Info akun Rover + daftar pencapaian |

---

## Struktur File

```
├── routes/
│   └── web.php                          ← Semua route aplikasi
│
├── app/Http/Controllers/
│   └── PageController.php               ← Satu-satunya controller
│
└── resources/views/
    ├── layouts/
    │   └── app.blade.php                ← Layout utama (kerangka HTML)
    ├── components/
    │   ├── navbar.blade.php             ← Komponen navbar
    │   └── footer.blade.php            ← Komponen footer
    ├── login.blade.php                  ← Halaman login
    ├── dashboard.blade.php              ← Halaman dashboard
    ├── pengelolaan.blade.php            ← Halaman pengelolaan
    └── profile.blade.php               ← Halaman profil
```

---

## Cara Menjalankan

```bash
# 1. Clone repository
git clone https://github.com/Senvahn/UTS_PWEB_242410101016
cd UTS_PWEB_242410101016

# 2. Install dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Jalankan server
php artisan serve
```

Buka browser dan akses `http://localhost:8000`

---

## Menambahkan Foto

Taruh semua gambar di dalam folder `public/images/` sesuai struktur berikut:

```
public/
└── images/
    ├── logotacet.jpg           ← logo di navbar
    ├── rover.jpg               ← foto profil di halaman Profil
    └── characters/
        ├── jinhsi.jpg
        ├── changli.jpg
        ├── cartethyia.jpg
        ├── camellya.jpg
        ├── carlotta.jpg
        ├── shorekeeper.jpg
        └── rover.jpg
```

> Jika foto belom ada, aplikasi otomatis menampilkan placeholder — tidak ada yang error.

### Alur Data (Request Flow)

```
[Form Login]
    → POST /login
    → PageController@prosesLogin
    → $request->input('nama', 'ingame_name')
    → redirect('/dashboard?nama=X&ign=Y')
    → PageController@showDashboard
    → $request->query('nama'), $request->query('ign')
    → return view('dashboard', compact(...))
    → dashboard.blade.php menampilkan data
```

### Blade Directives yang Digunakan

| Directive | Digunakan di |
|---|---|
| `@extends` | Semua file view (login, dashboard, pengelolaan, profile) |
| `@section` & `@endsection` | Semua file view, membungkus konten per slot |
| `@yield` | `app.blade.php` — menyediakan slot navbar, content, footer, style |
| `@include` | Dashboard, Pengelolaan, Profile — memanggil navbar & footer |
| `@foreach` | Dashboard (karakter), Pengelolaan resonator, Profile (pencapaian) |
| `@if` | Dashboard (cek rarity bintang), Login (tampilkan pesan error) |

### Array yang Di-render dari Controller ke View

| Variabel | Halaman | Jumlah Item |
|---|---|---|
| `$daftarKarakter` | Dashboard | 7 karakter |
| `$timAktif` | Pengelolaan | 3 karakter (Top 3 My Bini) |
| `$rosterLengkap` | Pengelolaan | 7 karakter (tabel resonator) |
| `$pencapaian` | Profil | 5 pencapaian |


*UTS Pemrograman Web Genap 2025/2026 — Universitas Jember*