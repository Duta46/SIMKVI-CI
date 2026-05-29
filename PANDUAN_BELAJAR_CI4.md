# 📚 Panduan Lengkap SIMKVI: Dasar CI4 hingga Persiapan Wawancara
## Proyek: Sistem Informasi Manajemen SIMKVI

Dokumen ini adalah referensi tunggal untuk memahami teknis aplikasi SIMKVI, mulai dari konsep dasar bagi pengguna Laravel hingga materi mendalam untuk persiapan wawancara kerja.

---

## BAGIAN 1: KONSEP DASAR (CI4 vs LARAVEL)

### 1. Perbandingan Struktur Folder
| Fitur | Laravel | CodeIgniter 4 |
| :--- | :--- | :--- |
| **Routing** | `routes/web.php` | `app/Config/Routes.php` |
| **Controller** | `app/Http/Controllers` | `app/Controllers` |
| **Model** | `app/Models` | `app/Models` |
| **View/Template** | `resources/views` | `app/Views` |
| **Migrasi DB** | `database/migrations` | `app/Database/Migrations` |
| **Seeder** | `database/seeders` | `app/Database/Seeds` |
| **CLI Tool** | `php artisan` | `php spark` |

### 2. Routing & Navigasi
- **Laravel:** `Route::get('/users', [UserController::class, 'index']);`
- **CI4:** `$routes->get('users', 'UserController::index');`

### 3. Controller & Request
**Mengambil Input:**
- **Laravel:** `$request->input('name')`
- **CI4:** `$this->request->getPost('name')`

**Validasi:**
```php
$rules = ['email' => 'required|valid_email'];
if (! $this->validate($rules)) {
    return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
}
```

### 4. Templating (View Layouts)
**Parent Layout (`app/Views/dashboard/layout.php`):**
Slot menggunakan `<?= $this->renderSection('content') ?>`.

**Child View:**
```php
<?= $this->extend('dashboard/layout') ?>
<?= $this->section('content') ?>
    <h1>Isi Halaman</h1>
<?= $this->endSection() ?>
```

---

## BAGIAN 2: TEKNIS LANJUTAN (MODEL & RELASI)

### 5. Relasi Model & Pencegahan N+1
CI4 tidak memiliki Eloquent otomatis, maka kita menggunakan **Join Query** untuk performa maksimal.

**Mencegah N+1 (Eager Loading Manual):**
Daripada melakukan query di dalam loop (N+1), kita menggabungkan tabel di Controller.
```php
// Contoh di UserController untuk mengambil Role sekaligus
$this->userModel->select('users.*, auth_groups_users.group')
                ->join('auth_groups_users', 'auth_groups_users.user_id = users.id')
                ->findAll();
```

### 6. Relasi Dosen & Prodi
Dosen dihubungkan ke Prodi via `prodi_id`. Di `DosenController`, data digabungkan agar Nama Prodi tampil tanpa query tambahan.

---

## BAGIAN 3: KEAMANAN & ROLE (SHIELD)

### 7. Filter (Middleware)
Konfigurasi di `app/Config/Filters.php`.
- **session:** Memastikan user harus login.
- **group:** Memastikan user memiliki role tertentu (misal: `group:superadmin`).

### 8. Hak Akses (RBAC) di SIMKVI
- **Super Admin:** CRUD Penuh (User, Prodi, Dosen).
- **Kaprodi:** CRUD Dosen, Lihat data lainnya.
- **Pimpinan:** Hanya Lihat (Monitoring).

---

## BAGIAN 4: PERSIAPAN WAWANCARA TEKNIS (INTERVIEW PREP)

### 9. High-Level Architecture
Jika ditanya arsitektur, jelaskan:
> "SIMKVI menggunakan arsitektur MVC yang didecouple. Autentikasi dikelola oleh Shield dengan enkripsi BCRYPT. Database dioptimalkan dengan Join Query untuk mencegah overhead N+1, dan UI dibangun dengan prinsip Clean Design menggunakan Inter Font & SweetAlert2."

### 10. Strategi UI/UX
- **Feedback:** SweetAlert2 memberikan respon real-time (Toast/Modal).
- **Aksesibilitas:** Sidebar responsif & Dashboard informatif untuk Pimpinan.

### 11. Simulasi Q&A (Tanya Jawab)
**Q: Apa itu Migrasi?**
**A:** "Version control untuk database, memastikan skema tabel sama di semua environment."

**Q: Bagaimana cara membatasi akses Pimpinan?**
**A:** "Saya menggunakan Filter Group di Routes dan logika `inGroup()` di View untuk menyembunyikan tombol aksi."

---

## BAGIAN 6: AUTENTIKASI (SESSION VS TOKEN)

Dalam aplikasi SIMKVI yang menggunakan Shield, penting untuk memahami dua cara user "dikenali" oleh server:

### 1. Session-Based Authentication (Digunakan di SIMKVI saat ini)
Cara kerja: Server membuat file "Sesi" di folder `writable/session` dan mengirimkan `session_id` ke browser via **Cookie**.
- **Kelebihan:** Sangat aman untuk aplikasi web (browser), mudah dikelola (Logout otomatis menghapus sesi di server).
- **Kekurangan:** "Stateful" (Server harus menyimpan data sesi), sulit jika aplikasi skala besar (banyak server).
- **Interaksi:** Otomatis ditangani oleh browser.

### 2. Token-Based Authentication (Contoh: JWT / API Key)
Cara kerja: Server tidak menyimpan data sesi. Setelah login, server memberikan "Kunci" (Token). Setiap request berikutnya, client harus mengirim token ini di **Header** (`Authorization: Bearer ...`).
- **Kelebihan:** "Stateless" (Server lebih ringan), sangat cocok untuk Mobile App (Android/iOS) atau sistem microservices.
- **Kekurangan:** Jika token dicuri, sulit dibatalkan kecuali masa berlakunya habis. Token harus disimpan secara manual di client (LocalStorage/Secure Storage).
- **Interaksi:** Harus diatur secara manual via JavaScript/Code.

### Tabel Perbandingan untuk Wawancara:

| Fitur | Session | Token (JWT/Shield Token) |
| :--- | :--- | :--- |
| **Penyimpanan** | Server-side (File/Database) | Client-side (Memory/Storage) |
| **Pengiriman** | Cookie (Otomatis) | Header (Manual) |
| **Kebutuhan** | Web Dashboard (SIMKVI) | Mobile App / External API |
| **Keamanan** | Rentan CSRF (Tapi ada filter CSRF) | Rentan XSS |

**Jawaban Wawancara:** 
> "Saat ini SIMKVI menggunakan **Session Auth** karena fokus utama kita adalah Dashboard Web yang membutuhkan keamanan cookie tingkat tinggi dan manajemen status login yang ketat. Namun, Shield sudah mendukung **Token Auth** jika kedepannya kita ingin mengembangkan aplikasi mobile untuk SIMKVI."

---

## BAGIAN 7: GLOSARIUM TEKNIS (PENTING UNTUK INTERVIEW)

### 1. Cookie
Adalah file teks kecil yang disimpan di browser user.
- **Fungsi:** Menyimpan `session_id` atau preferensi pengguna (seperti tema dark/light).
- **Keamanan:** Di SIMKVI, kita menggunakan flag `HttpOnly` agar cookie tidak bisa dicuri oleh skrip jahat (XSS).

### 2. Stateless
Adalah arsitektur komunikasi di mana server tidak menyimpan data status pengguna antar request.
- **Kaitan dengan Token:** Token-based auth (JWT) biasanya bersifat stateless. Server tidak perlu tahu siapa yang login di memorinya; server hanya memvalidasi token yang dikirim user di setiap request.
- **Keuntungan:** Memudahkan "Scaling" (menambah banyak server) karena tidak perlu sinkronisasi file sesi antar server.

---

## BAGIAN 8: PERINTAH CLI (SPARK)
- `php spark serve` : Jalankan server.
- `php spark migrate` : Update database.
- `php spark db:seed UserSeeder` : Isi data awal.
- `php spark routes` : Cek semua URL.

---
*Dokumen ini mencakup seluruh perjalanan pembangunan SIMKVI. Gunakan sebagai panduan belajar harian dan persiapan karir.*
