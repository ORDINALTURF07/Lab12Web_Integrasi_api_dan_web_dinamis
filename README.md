# LAPORAN PRAKTIKUM 12

## INTEGRASI API DAN WEB DINAMIS (REST API, JSON, HTTP METHOD, FETCH/AJAX)

### Identitas Mahasiswa

- **Nama:** UGI INSAN MULYAWAN
- **NIM:** 312510268
- **Program Studi:** Teknik Informatika
- **Mata Kuliah:** Pemrograman Web
- **Praktikum:** Praktikum 12 — Integrasi API dan Web Dinamis

---

## Pengertian REST API, JSON, dan Fetch/AJAX

API (*Application Programming Interface*) adalah antarmuka yang memungkinkan dua
perangkat lunak saling bertukar data, misalnya halaman web (*frontend*) meminta daftar
artikel kepada server (*backend*). REST API adalah gaya perancangan API yang berbasis
*resource* dan HTTP, di mana setiap resource memiliki alamat (*endpoint*) seperti
`/api/artikel.php`, dan jenis operasinya ditentukan oleh *HTTP method*: `GET` untuk
membaca, `POST` untuk membuat, `PUT`/`PATCH` untuk mengubah, dan `DELETE` untuk menghapus.

Data pada API dipertukarkan dalam format JSON (*JavaScript Object Notation*), yaitu teks
ringan berbentuk pasangan *key-value*, misalnya `{"id":1,"judul":"Belajar API"}`. Server
membalas setiap request dengan *status HTTP* (misalnya `200`, `201`, `400`, `401`, `403`,
`404`, `405`, `500`) dan *body* JSON. Di sisi browser, Fetch API (AJAX) dipakai untuk
mengirim request HTTP secara *asynchronous* dari JavaScript sehingga data dapat diambil
dan dikirim tanpa memuat ulang seluruh halaman.

Pada praktikum ini, pertukaran data melalui REST API ditambahkan ke project Praktikum 10
dan 11 tanpa membuat aplikasi baru. Bagian yang ditambahkan meliputi endpoint
`api/artikel.php`, JavaScript Fetch `assets/js/artikel-api.js`, halaman pemanggil
`module/artikel/api-demo.php`, perluasan class `Database` dengan method publik, serta
penyesuaian *front controller* `index.php` dan template navigasi.

## Tujuan Praktikum

1. Menjelaskan API, REST, endpoint, request, response, dan JSON.
2. Mengidentifikasi HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membangun endpoint API sederhana pada project PHP modular.
4. Menghasilkan respons JSON dengan status HTTP yang sesuai.
5. Mengakses API menggunakan Fetch dan mengolah respons JSON.
6. Mengirim data dari browser ke server menggunakan Fetch.
7. Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.

## Struktur File

Struktur folder project yang digunakan adalah sebagai berikut.

```text
Lab12Web_Integrasi_API_Dan_Web_Dinamis/
│
├── .htaccess
├── config.php
├── helpers.php
├── index.php             [DIUBAH]
├── database.sql
├── README.md
│
├── images/
│
├── api/                  [BARU]
│   └── artikel.php
│
├── assets/
│   ├── css/
│   │   └── style.css     [DIUBAH]
│   └── js/               [BARU]
│       └── artikel-api.js
│
├── class/
│   ├── Database.php      [DIPERLUAS]
│   ├── Form.php
│   └── Auth.php
│
├── module/
│   ├── artikel/
│   │   ├── _form.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   ├── hapus.php
│   │   └── api-demo.php  [BARU]
│   ├── kategori/
│   ├── auth/
│   ├── dashboard/
│   ├── profil/
│   └── admin/
│
└── template/
    ├── header.php
    ├── sidebar.php       [DISESUAIKAN]
    └── footer.php
```

Keterangan:

- Folder `images/` digunakan untuk menyimpan screenshot hasil praktikum sebagai
  dokumentasi laporan pada `README.md`.
- File `api/artikel.php` adalah endpoint REST API yang mengirim JSON murni (tanpa
  header/footer HTML) dan menangani method GET, POST, PUT, PATCH, dan DELETE.
- File `assets/js/artikel-api.js` berisi kode Fetch untuk mengambil daftar artikel,
  mengirim data baru, mengubah, dan menghapus artikel.
- File `module/artikel/api-demo.php` adalah halaman pemanggil API yang berisi form dan
  daftar artikel, dan rutenya didaftarkan pada *whitelist* `index.php` (wajib login).
- File `class/Database.php` diperluas dengan method publik `getAllArticles()`,
  `getArticle()`, `createArticle()`, `updateArticle()`, dan `deleteArticle()`. Properti
  koneksi `$conn` tetap `protected` sehingga enkapsulasi class terjaga.
- Class `Auth`, modul `auth`, CRUD artikel dan kategori dari Praktikum 10 dan 11 tetap
  dipertahankan.

![Struktur folder](images/struktur%20codingan%201.png)

![Struktur folder](images/struktur%20codingan%202.png)

![Struktur folder](images/struktur%20codingan%203.png)

## Persiapan Praktikum

### 1. Menyiapkan Folder Project

**Pembahasan:**

Project Praktikum 10 dan 11 digunakan kembali sebagai dasar, kemudian disusun dalam
folder `Lab12Web_Integrasi_API_Dan_Web_Dinamis` di dalam direktori `htdocs` XAMPP
(`C:\xampp\htdocs\Lab12Web_Integrasi_API_Dan_Web_Dinamis`). Seluruh bagian sebelumnya
(class `Form`, `Database`, `Auth`, routing whitelist, direktori `module`, template, serta
fitur login) dipertahankan. Praktikum ini hanya menambahkan direktori `api/` dan
`assets/js/`, halaman demo, serta memperluas class `Database`.

Karena nama folder berubah, nilai `BASE_URL` pada `index.php` dan `RewriteBase` pada
`.htaccess` disesuaikan dengan nama folder yang baru.

### Screenshot Struktur Folder

![Struktur folder project](images/folder.png)

**Keterangan:**

Screenshot menunjukkan susunan folder dan file project di dalam `htdocs`, termasuk
folder `api/` dan `assets/js/` yang baru.

### 2. Menjalankan Server Lokal (Apache & MySQL)

**Pembahasan:**

XAMPP Control Panel dibuka, lalu modul **Apache** dan **MySQL** dijalankan dengan
menekan tombol **Start**. Apache memproses skrip PHP dan aturan `.htaccess`
(*mod_rewrite*), sedangkan MySQL melayani query ke database `latihan_oop`. Setelah kedua
layanan aktif, aplikasi diakses melalui browser pada alamat:

```text
http://localhost/Lab12Web_Integrasi_API_Dan_Web_Dinamis/
```

### Screenshot XAMPP

![XAMPP Apache dan MySQL](images/XAMPP%20AND%20APACHE.png)

**Keterangan:**

Apache dan MySQL berjalan aktif sehingga aplikasi dapat terhubung ke database.

### 3. Pengecekan Database

**Pembahasan:**

Praktikum 12 tidak menambah tabel atau kolom baru. Endpoint API memakai tabel `artikel`
dari Praktikum 10, sedangkan autentikasi memakai tabel `users` dari Praktikum 11.
Struktur tabel diperiksa melalui phpMyAdmin dengan perintah berikut:

```sql
SHOW TABLES;
DESCRIBE artikel;
DESCRIBE users;
```

Kolom tabel `artikel` yang dipakai API: `id`, `judul`, `isi`, `status`, `tag`, dan
`created_at`.

### Screenshot Database

![Struktur tabel artikel](images/desc%20artikel.png)

![Struktur tabel users](images/desc%20users.png)

![Struktur show tables](images/show%20tables.png)

**Keterangan:**

Tabel `artikel` dan `users` sudah tersedia sehingga tidak diperlukan perubahan skema.

---

# LANGKAH-LANGKAH PRAKTIKUM

## 1. Memperluas Class Database (`class/Database.php`)

**Pembahasan:**

Constructor, properti koneksi, `config.php`, dan seluruh method dari praktikum
sebelumnya dipertahankan. Karena properti `$conn` bersifat `protected`, endpoint tidak
mengaksesnya langsung. Sebagai gantinya ditambahkan method publik di bagian akhir class:

- `getAllArticles()` mengambil seluruh artikel (`id`, `judul`, `isi`, `status`, `tag`,
  `created_at`) berurutan dari yang terbaru.
- `getArticle($id)` mengambil satu artikel berdasarkan `id`, atau `null` jika tidak ada.
- `createArticle($judul, $isi)` menyimpan artikel baru dan mengembalikan `id`-nya.
- `updateArticle($id, $judul, $isi)` memperbarui judul dan isi artikel.
- `deleteArticle($id)` menghapus artikel dan mengembalikan jumlah baris yang terhapus.

Seluruh method memakai *prepared statement* sehingga input tidak digabung langsung ke
dalam query.

### Screenshot Codingan

![Codingan Database.php](images/codingan%20database%201.png)

![Codingan Database.php](images/codingan%20database%202.png)

![Codingan Database.php](images/codingan%20database%203.png)

![Codingan Database.php](images/codingan%20database%204.png)

![Codingan Database.php](images/codingan%20database%205.png)

![Codingan Database.php](images/codingan%20database%206.png)

![Codingan Database.php](images/codingan%20database%207.png)

![Codingan Database.php](images/codingan%20database%208.png)

**Keterangan:**

Pemisahan query ke class `Database` menjaga enkapsulasi, sesuai catatan pada modul.

## 2. Membuat Endpoint GET (`api/artikel.php`)

**Pembahasan:**

File `api/artikel.php` dibuat sebagai endpoint mandiri yang mengirim JSON murni. Di awal
file, session dimulai, `config.php` dan `Database.php` dimuat, lalu header
`Content-Type: application/json; charset=utf-8` ditetapkan. Fungsi `respond()` dipakai
untuk mengirim status HTTP dan body JSON secara seragam.

Untuk method GET, endpoint mengembalikan daftar artikel dalam format:

```json
{"success":true,"data":[{"id":1,"judul":"Mengenal OOP di PHP","isi":"...","status":"publish","tag":"php, oop","created_at":"2026-12-07 10:00:00"}]}
```

Jika parameter `?id=` dikirim, endpoint mengembalikan satu artikel (atau `404` jika
tidak ditemukan). Method di luar `GET`, `POST`, `PUT`, `PATCH`, dan `DELETE` dibalas
status `405`, sedangkan kegagalan server (misalnya database mati) dibalas status `500`
dengan pesan umum; detail galat hanya dicatat dengan `error_log()`.

### Screenshot Codingan

![Codingan api artikel](images/codingan%20api-artikel%201.png)

![Codingan api artikel](images/codingan%20api-artikel%202.png)

![Codingan api artikel](images/codingan%20api-artikel%203.png)

![Codingan api artikel](images/codingan%20api-artikel%204.png)

![Codingan api artikel](images/codingan%20api-artikel%205.png)

![Codingan api artikel](images/codingan%20api-artikel%206.png)

### Hasil Browser

![Hasil JSON GET](images/hasil%20artikel%20via%20api.png)

**Keterangan:**

Endpoint dibuka langsung pada alamat `.../api/artikel.php` dan menampilkan JSON tanpa
header/footer HTML.

## 3. Mengambil Data dengan Fetch (`assets/js/artikel-api.js`)

**Pembahasan:**

File `assets/js/artikel-api.js` berisi fungsi `loadArtikel()` yang memanggil endpoint
dengan `fetch()`. Alamat endpoint tidak ditulis permanen, melainkan dibaca dari atribut
`data-api` pada halaman sehingga tetap berjalan walaupun nama folder berubah.

Alur fungsi tersebut:

1. Menampilkan teks *"Memuat data..."* (*loading state*).
2. Memanggil `fetch()`, lalu memeriksa `response.ok` dan `result.success`.
3. Mengosongkan wadah dengan `replaceChildren()`, lalu membuat elemen `article`, `h3`,
   dan `p` untuk tiap artikel.
4. Menampilkan *"Belum ada artikel."* jika data kosong (*empty state*).
5. Menampilkan pesan galat di halaman jika request gagal (*error state*).

Teks artikel dimasukkan dengan `textContent`, bukan `innerHTML`, sehingga karakter HTML
pada data tampil sebagai teks dan tidak dieksekusi (pencegahan XSS).

### Screenshot Codingan

![Codingan artikel-api.js](images/codingan%20artikel%20js%201.png)

![Codingan artikel-api.js](images/codingan%20artikel%20js%202.png)

![Codingan artikel-api.js](images/codingan%20artikel%20js%203.png)

![Codingan artikel-api.js](images/codingan%20artikel%20js%204.png)

![Codingan artikel-api.js](images/codingan%20artikel%20js%205.png)

![Codingan artikel-api.js](images/codingan%20artikel%20js%206.png)

**Keterangan:**

Fungsi dipanggil otomatis saat halaman selesai dimuat melalui `DOMContentLoaded`.

## 4. Halaman Pemanggil API dan Route (`module/artikel/api-demo.php`, `index.php`)

**Pembahasan:**

Halaman demo `module/artikel/api-demo.php` berisi form (judul dan isi), pesan status
(`#pesan-api`), dan wadah daftar artikel (`#daftar-artikel`). Halaman ini juga membuat
token CSRF di session dan meneruskannya ke JavaScript melalui atribut `data-csrf`.

Route `artikel/api-demo` didaftarkan pada *whitelist* `$routes` di `index.php`, diberi
judul halaman, dan dimasukkan ke `$protectedRoutes` sehingga hanya dapat dibuka setelah
login. Router tetap memakai *whitelist*, tidak membentuk path file dari input URL.

### Screenshot Codingan

![Codingan api-demo](images/codingan%20api-demo%201.png)

![Codingan api-demo](images/codingan%20api-demo%202.png)

![Codingan index.php](images/codingan%20index%201.png)

![Codingan index.php](images/codingan%20index%202.png)

![Codingan index.php](images/codingan%20index%203.png)

![Codingan index.php](images/codingan%20index%204.png)

### Hasil Browser

![Hasil halaman api-demo](images/hasil%20api-demo.png)

**Keterangan:**

Halaman demo menampilkan form di bagian atas dan daftar artikel hasil GET di bawahnya.

## 5. Mengirim Data dengan POST (`api/artikel.php`)

**Pembahasan:**

Blok POST pada endpoint menerima data JSON dari browser. Urutan pemeriksaannya:

1. **Login.** Jika `$_SESSION['user']` tidak ada, endpoint membalas status `401` berupa
   JSON (bukan redirect HTML).
2. **CSRF.** Token pada header `X-CSRF-Token` dibandingkan dengan token di session
   memakai `hash_equals()`; jika berbeda, dibalas status `403`.
3. **Body JSON.** Body dibaca dengan `json_decode(file_get_contents('php://input'),
   true)`; body yang bukan JSON dibalas `400`.
4. **Validasi.** Judul dan isi di-`trim()` dan tidak boleh kosong (status `400`), dan
   judul maksimal 200 karakter.
5. **Simpan.** Data disimpan melalui `createArticle()` dengan prepared statement, lalu
   dibalas status `201` beserta `id` artikel baru.

Contoh request dan response:

```json
POST /api/artikel.php
{"judul":"Belajar API","isi":"Isi artikel"}
```

```json
HTTP 201
{"success":true,"message":"Artikel berhasil ditambahkan","id":3}
```

### Hasil Browser

![Network POST](images/network.png)

![Data tersimpan di database](images/database%20tersimpan.png)

**Keterangan:**

Pada tab Network terlihat method `POST`, status `201`, *request payload* JSON, dan
response JSON. Data baru muncul di tabel `artikel`.

## 6. Mengirim Form dengan Fetch (`assets/js/artikel-api.js`)

**Pembahasan:**

Form pada halaman demo dikirim tanpa reload. Pada *event* `submit`, `preventDefault()`
mencegah pengiriman form biasa, lalu nilai judul dan isi diambil, diubah menjadi JSON
dengan `JSON.stringify()`, dan dikirim memakai `fetch()` dengan method `POST`, header
`Content-Type: application/json`, dan `X-CSRF-Token`. Setelah berhasil, pesan sukses
ditampilkan, form dikosongkan dengan `form.reset()`, dan `loadArtikel()` dipanggil ulang
agar daftar langsung diperbarui. Jika gagal, pesan galat dari server ditampilkan di
elemen `#pesan-api`.

### Screenshot Codingan

![Codingan submit form](images/js%20form%201.png)

![Codingan submit form](images/js%20form%202.png)

### Hasil Browser

![Hasil POST berhasil](images/validasi%20berhasil.png)

![Hasil POST gagal validasi](images/validasi%20gagal.png)

**Keterangan:**

Artikel baru langsung tampil di daftar tanpa memuat ulang halaman, sedangkan form kosong
ditolak dengan pesan validasi dari server.

## 7. Pengayaan PUT/PATCH dan DELETE (`api/artikel.php`)

**Pembahasan:**

ID resource dikirim melalui query string, misalnya `api/artikel.php?id=5`, dan
divalidasi dengan `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`; ID yang tidak
valid dibalas `400`.

- **PUT** mengganti seluruh resource sehingga `judul` dan `isi` wajib dikirim.
- **PATCH** hanya mengubah field yang dikirim (minimal salah satu).
- Jika artikel tidak ditemukan, endpoint membalas `404`; jika berhasil, `200`.
- **DELETE** memanggil `deleteArticle()` yang mengembalikan jumlah baris terhapus. Jika
  hasilnya kurang dari 1, endpoint membalas `404`, jika tidak `200`.

Pada halaman demo, tombol **Ubah** mengisi form dengan data artikel lalu mengirim
request `PUT`, sedangkan tombol **Hapus** meminta konfirmasi lalu mengirim `DELETE`.
Seluruh operasi ini wajib login dan menyertakan token CSRF.

### Screenshot Codingan

![Codingan PUT dan DELETE](images/js%20delete.png)

### Hasil Browser

![Hasil ubah artikel](images/ubah%20artikel.png)

![Hasil hapus artikel](images/delete%20artikel.png)

**Keterangan:**

Pada tab Network terlihat method `PUT` dan `DELETE` dengan status `200`.

## 8. Keamanan API (`api/artikel.php`)

**Pembahasan:**

Beberapa langkah keamanan diterapkan pada endpoint:

- Validasi input dilakukan di server; validasi JavaScript hanya membantu pengguna.
- Seluruh query memakai *prepared statement*.
- Status HTTP dibuat tepat, dan detail galat/database tidak dikirim ke client.
- `Content-Type: application/json; charset=utf-8` selalu ditetapkan.
- Method tulis (POST, PUT, PATCH, DELETE) dibatasi dengan autentikasi.
- Request berbasis cookie session dilindungi dari CSRF dengan token pada header
  `X-CSRF-Token` yang dibandingkan memakai `hash_equals()`.
- Respons tidak memuat `password_hash` atau data sensitif lain.
- Data ditampilkan dengan `textContent` agar tidak terjadi XSS.

### Screenshot Codingan

![Codingan requireAuth dan CSRF](images/CSRF.png)

**Keterangan:**

Pemeriksaan login dan CSRF dilakukan di awal sebelum data diproses.

## 9. Penyesuaian Navigasi dan Styling (`template/sidebar.php`, `assets/css/style.css`)

**Pembahasan:**

Pada `template/sidebar.php` ditambahkan menu **Artikel via API** yang menuju
`artikel/api-demo`, dan penanda menu aktif disesuaikan agar menu *Daftar Artikel* tidak
ikut aktif pada halaman demo. Pada `assets/css/style.css` ditambahkan gaya `.api-item`
dan `.api-actions` untuk tampilan kartu artikel dan tombol aksinya.

### Screenshot Codingan

![Codingan sidebar](images/sidebar.png)

![Codingan css](images/css%201.png)

![Codingan css](images/css%202.png)

![Codingan css](images/css%201.png)

![Codingan css](images/css%201.png)

![Codingan css](images/css%201.png)

![Codingan css](images/css%201.png)

![Codingan css](images/css%201.png)

![Codingan css](images/css%201.png)

### Hasil Browser

![Hasil sidebar](images/hasil%20sidebar.png)

**Keterangan:**

Menu Artikel via API muncul pada sidebar setelah login.

---

# KONFIGURASI DAN CARA MENJALANKAN APLIKASI

1. Salin folder `Lab12Web_Integrasi_API_Dan_Web_Dinamis` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** pada XAMPP Control Panel (pastikan `mod_rewrite`
   aktif).
3. Pastikan database `latihan_oop` sudah ada. Jika belum, buka
   `http://localhost/phpmyadmin` lalu *import* file `database.sql`.
4. Sesuaikan `config.php` jika kredensial MySQL berbeda (default XAMPP: user `root`,
   password kosong).
5. Jika nama folder berbeda, ubah konstanta `BASE_URL` pada `index.php` dan
   `RewriteBase` pada `.htaccess`.
6. Buka `http://localhost/Lab12Web_Integrasi_API_Dan_Web_Dinamis/`, lalu login.
7. Buka JSON GET pada `.../api/artikel.php`, atau halaman demo pada
   `.../artikel/api-demo`.

## Daftar Endpoint API

URL dasar: `http://localhost/Lab12Web_Integrasi_API_Dan_Web_Dinamis/api/artikel.php`

| Method | URL | Login | Fungsi | Status sukses |
|---|---|---|---|---|
| GET | `api/artikel.php` | Tidak | Daftar artikel | 200 |
| GET | `api/artikel.php?id=5` | Tidak | Satu artikel | 200 / 404 |
| POST | `api/artikel.php` | Ya | Tambah artikel | 201 |
| PUT | `api/artikel.php?id=5` | Ya | Ganti judul dan isi | 200 |
| PATCH | `api/artikel.php?id=5` | Ya | Ubah sebagian field | 200 |
| DELETE | `api/artikel.php?id=5` | Ya | Hapus artikel | 200 |
| Method lain | - | - | Ditolak | 405 |

## Format Request dan Response

Request tulis memakai header `Content-Type: application/json` dan `X-CSRF-Token`, dengan
body:

```json
{"judul":"Belajar API","isi":"Isi artikel"}
```

Response sukses:

```json
{"success":true,"message":"Artikel berhasil ditambahkan","id":3}
```

Response gagal:

```json
{"success":false,"message":"Judul dan isi wajib diisi"}
```

## Daftar Route Aplikasi

| Route | Keterangan | Akses |
|---|---|---|
| `auth/register`, `auth/login` | Registrasi dan login | Publik |
| `auth/logout` | Menghapus session | Pengguna login |
| `dashboard/index`, `profil/index` | Dashboard dan profil | Wajib login |
| `artikel/*`, `kategori/*` | CRUD artikel dan kategori | Wajib login |
| `artikel/api-demo` | Halaman pemanggil API | Wajib login |
| `admin/kelola` | Daftar pengguna | Role `admin` |
| Route lain | Halaman 404 | - |

## Akun Uji

| Email | Role | Password |
|---|---|---|
| `admin@example.com` | admin | Dibuat saat registrasi (tidak dicantumkan) |
| akun lain hasil registrasi | user | Dibuat saat registrasi (tidak dicantumkan) |

Password asli tidak dicantumkan pada laporan.

---

# PENGUJIAN API

| No | Skenario | Cara Uji | Hasil yang Diharapkan | Hasil |
|---|---|---|---|---|
| 1 | GET endpoint artikel | Buka URL endpoint | Status 200 dan JSON daftar artikel | Sesuai |
| 2 | GET saat tabel kosong | Hapus semua artikel, lalu GET | Data berupa array kosong | Sesuai |
| 3 | POST tanpa judul/isi | Kirim form kosong lewat Console | Status 400 dan pesan validasi | Sesuai |
| 4 | POST tanpa login | Logout, lalu `fetch` POST dari Console | Status 401 dan JSON, bukan redirect HTML | Sesuai |
| 5 | POST valid setelah login | Isi form di halaman demo | Status 201 dan data tersimpan | Sesuai |
| 6 | Method tidak didukung | Postman dengan method OPTIONS | Status 405 | Sesuai |
| 7 | Database tidak tersedia | Matikan MySQL, lalu GET | Status 500 dengan pesan umum | Sesuai |
| 8 | Fetch gagal jaringan | Matikan Apache, muat ulang daftar | Pesan error tampil di halaman | Sesuai |
| 9 | Data berisi karakter HTML | Simpan judul `<b>tes</b>` | Tampil sebagai teks, tidak dieksekusi | Sesuai |
| 10 | PUT valid setelah login | Klik Ubah di halaman demo | Status 200 dan data berubah | Sesuai |
| 11 | DELETE valid setelah login | Klik Hapus di halaman demo | Status 200 dan data terhapus | Sesuai |
| 12 | CRUD dan login Praktikum 10-11 | Coba tambah/ubah/hapus dan login | Tetap berjalan normal | Sesuai |

---

# KENDALA DAN SOLUSI

**1. Properti koneksi `$conn` tidak dapat diakses dari endpoint.**
Contoh pada modul memakai `$db->conn->query(...)`, padahal `$conn` pada class `Database`
bersifat `protected`. Solusinya, enkapsulasi dipertahankan dengan menambahkan method
publik `getAllArticles()`, `createArticle()`, `updateArticle()`, dan `deleteArticle()`
pada `Database.php`, lalu endpoint memanggil method tersebut.

**2. POST dari Postman ditolak (401 atau 403).**
Endpoint tulis memakai session cookie dan token CSRF, sedangkan Postman tidak membawa
session maupun token dari halaman. Solusinya, pengujian POST kosong dan tanpa login
dilakukan lewat Console browser pada halaman demo, dan Postman dipakai untuk pengujian
GET dan method yang tidak didukung (405).

**3. Login admin gagal karena password lupa.**
Password tersimpan sebagai hash sehingga tidak dapat dibaca kembali dari database.
Solusinya, kolom `password_hash` akun admin diganti dengan hash baru melalui phpMyAdmin
(`UPDATE users SET password_hash = '...' WHERE id = 2;`), lalu login dengan password baru.

**4. Tampilan tidak muncul setelah nama folder berubah.**
Nilai `BASE_URL` dan `RewriteBase` masih memakai nama folder lama sehingga CSS dan tautan
menu tidak ditemukan. Solusinya, kedua nilai tersebut disesuaikan dengan nama folder baru
pada `index.php` dan `.htaccess`.

---

# PERTANYAAN PEMAHAMAN

## 1. Perbedaan API dan REST API
API adalah antarmuka umum agar satu perangkat lunak dapat berkomunikasi dengan perangkat
lunak lain. REST API adalah salah satu gaya perancangan API yang memakai HTTP dan
berbasis *resource*, di mana setiap resource punya alamat sendiri dan operasinya
ditentukan oleh HTTP method.

## 2. Fungsi Endpoint
Endpoint adalah alamat resource yang menerima request, misalnya `GET /api/artikel.php`.
Endpoint menjadi pintu masuk client untuk membaca atau mengubah data di server.

## 3. Perbedaan GET, POST, PUT/PATCH, dan DELETE
`GET` membaca data, `POST` membuat data baru, `PUT` mengganti seluruh resource,
`PATCH` mengubah sebagian resource, dan `DELETE` menghapus resource.

## 4. Mengapa API Sering Menggunakan JSON?
JSON berupa teks yang ringan, mudah dibaca manusia, ringkas, dan didukung hampir semua
bahasa pemrograman. Di JavaScript, JSON dapat langsung diubah menjadi objek dengan
`response.json()`, dan di PHP dengan `json_decode()`.

## 5. Perbedaan Request Body JSON dengan Form-urlencoded
Form-urlencoded mengirim data sebagai pasangan `key=value` yang digabung dengan `&`
(misalnya `judul=Belajar&isi=Isi`) dan dibaca PHP lewat `$_POST`. JSON mengirim data
terstruktur (objek, array, angka, boolean) dengan header `Content-Type:
application/json` dan dibaca lewat `php://input` lalu `json_decode()`.

## 6. Mengapa `response.ok` Perlu Diperiksa sebelum Memproses Fetch?
`fetch()` hanya gagal (*reject*) jika terjadi masalah jaringan; status error seperti 400,
401, atau 500 tetap dianggap berhasil mengirim request. Karena itu `response.ok` diperiksa
agar respons error tidak diproses sebagai data normal dan pesan galat dapat ditampilkan.

## 7. Fungsi `JSON.stringify()` dan `response.json()`
`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk dikirim sebagai
body request. `response.json()` membaca body respons yang berupa teks JSON dan mengubahnya
menjadi objek JavaScript (mengembalikan *promise*).

## 8. Mengapa POST Harus Divalidasi di Server?
Validasi JavaScript dapat dilewati dengan mengirim request langsung (misalnya lewat
Postman atau Console). Validasi di server memastikan data yang disimpan selalu sesuai
aturan, sehingga aplikasi aman dari data kosong, terlalu panjang, atau berbahaya.

## 9. Mengapa API Berbasis Session Cookie Perlu Mempertimbangkan CSRF?
Browser otomatis menyertakan cookie session pada setiap request ke situs yang sama,
termasuk request yang dipicu halaman milik penyerang. Tanpa perlindungan, penyerang dapat
membuat pengguna yang sedang login mengirim request tulis tanpa disadari. Token CSRF yang
wajib dikirim lewat header memastikan request berasal dari halaman aplikasi sendiri.

## 10. Perbedaan Status 401, 403, 404, dan 500
- `401 Unauthorized`: pengguna belum login atau belum terautentikasi.
- `403 Forbidden`: pengguna sudah dikenali tetapi tidak berhak (atau token CSRF salah).
- `404 Not Found`: resource yang diminta tidak ditemukan.
- `500 Internal Server Error`: terjadi kesalahan pada sisi server.

---

# KESIMPULAN

Berdasarkan Praktikum 12, pertukaran data melalui REST API berhasil diintegrasikan ke
project Praktikum 10 dan 11 tanpa membuat aplikasi baru. Endpoint `api/artikel.php`
menghasilkan JSON dengan status HTTP yang sesuai untuk method GET, POST, PUT/PATCH, dan
DELETE, sedangkan Fetch API pada `assets/js/artikel-api.js` mengambil dan mengirim data
tanpa memuat ulang halaman, lengkap dengan tampilan *loading*, kosong, dan galat.

Keamanan endpoint dijaga melalui validasi di server, *prepared statement*, pembatasan
method tulis hanya untuk pengguna yang sudah login (status 401), perlindungan CSRF
(status 403), pesan galat umum untuk kesalahan server (status 500), serta penampilan data
dengan `textContent`. Struktur modular, CRUD, dan autentikasi dari Praktikum 10 dan 11
tetap berjalan, dan seluruh skenario pengujian berjalan sesuai hasil yang diharapkan.

---

# DOKUMENTASI

Seluruh screenshot codingan, hasil tampilan browser, dan tab Network disimpan di dalam
folder `images/` pada direktori `Lab12Web_Integrasi_API_Dan_Web_Dinamis`. Pastikan nama
file gambar pada folder `images/` sesuai dengan tautan gambar yang tercantum di dalam
`README.md` sebelum diunggah ke repository GitHub.