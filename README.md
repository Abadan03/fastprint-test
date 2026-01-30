FastPrint Product Management System
    Sistem manajemen produk sederhana yang terintegrasi dengan API FastPrint. Dibangun menggunakan Laravel 12 dan Tailwind CSS.

### Tech Stack yang digunakan 🛠️
- **Laravel 12**
- **TailwindCSS** 
- **MYSQL** 

### Basic Structure Project 📁
- Layouts = Terletak di `resources/views/layouts/app.blade.php`. Digunakan sebagai *root wrapper* yang mencakup Navbar, Flash Messages (Alert), dan struktur HTML utama agar kode lebih rapih dan tidak repeat code.
- Admin = Folder view yang diorganisir berdasarkan modul untuk meningkatkan keterbacaan kode dan kemudahan *maintenance*.

### Struktur Database & Migrasi Project 📂
- Kategori = Dibuat sebagai Data Master untuk produk (one to many).
- Status = Dibuat sebagai Data Master untuk produk (one to many).
- Produk = Dibuat sebagai Data Transaksi atau Main Entity untuk suatu produk.

### **Schema Highlights (Tabel Produk):**
```php
    $table->unsignedBigInteger('id_produk')->nullable(); // ID Unik dari API
    $table->string('nama_produk');
    $table->unsignedBigInteger('harga');
    $table->foreignId('kategori_id')->constrained('kategori'); // Many-to-One
    $table->foreignId('status_id')->constrained('status');     // Many-to-One
```

### Fitur Utama dari Project ini 🧑‍🚀
- Fetch API = Sinkronisasi data otomatis dari API Fastprint dengan autentikasi username dan password(MD5 Hash).
- CRUD Produk = Tambah, Edit, dan Hapus.
- Filtering = Otomatis menampilkan data produk dengan status 'bisa dijual'.
- Validation = Validasi input harga (harus angka) dan nama produk pada form tambah produk dan edit produk. Ketika ingin menghapus produk, ada validation confirmation alert terlebih dahulu.

### 📂 Persiapan Database
- Buat database baru di MySQL dengan nama `fastprint_test`.
- Import file database yang ada di folder `/sql/fastprint_test.sql`.
- Atau, bisa menjalankan `php artisan migrate` jika ingin menggunakan migrasi bersih.

### Instalasi Project 🚀
**Dengan asumsi project sudah di clone atau di download lalu di extract**.
- Composer Install (root project)
- npm install && npm run build (root project)
- cp .env.example .env
***Note**:Jangan lupa atur database di file .env* 
- php artisan key:generate (root project)
- php artisan migrate (root project)
- Jalankan Aplikasi dengan "composer run dev" (terminal root project)
