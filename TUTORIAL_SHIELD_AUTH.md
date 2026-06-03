# Tutorial Lengkap CodeIgniter 4 Shield (SIMKVI-CI Edition)

Panduan ini disesuaikan khusus untuk aplikasi **SIMKVI-CI** Anda. Kita akan membahas cara mengatur autentikasi, middleware (Filters), dan pembagian Role berdasarkan struktur prodi, dosen, dan mahasiswa.

---

## 1. Konfigurasi Grup & Role (Roles)
Di SIMKVI-CI, role Anda didefinisikan di `app/Config/AuthGroups.php`.

**Struktur Role Anda:**
- `superadmin`: Kontrol penuh sistem.
- `pimpinan`: Memantau data (View Only).
- `kaprodi`: Mengelola data di tingkat Program Studi.
- `user`: Pengguna umum.

---

## 2. Penjelasan Permissions Matrix (`$matrix`)
Ini adalah bagian yang paling sering membuat bingung. Mari kita bedah:

### Apa itu `$matrix`?
Jika `$groups` adalah **siapa** orangnya (Role), maka `$matrix` adalah **apa** yang boleh mereka lakukan (Hak Akses).

**Contoh di file Anda:**
```php
public array $matrix = [
    'superadmin' => [
        'admin.*',  // Boleh semua yang berawalan admin
        'users.*',  // Boleh semua yang berawalan users
        'data.*',   // Boleh semua yang berawalan data
    ],
    'kaprodi' => [
        'admin.access', // Hanya boleh akses masuk admin
        'data.*',       // Boleh tambah/edit/hapus data (Mahasiswa/Dosen)
    ],
];
```

**Mengapa menggunakan Matrix?**
Agar kode Anda tidak kaku. Dibandingkan mengecek Role:
`if ($user->inGroup('superadmin'))` (Kaku)

Lebih baik mengecek Izin:
`if ($user->hasPermission('data.manage'))` (Fleksibel)

*Artinya, jika suatu saat 'Pimpinan' juga boleh mengelola data, Anda cukup ubah di Matrix tanpa mengubah kode di Controller.*

---

## 3. Implementasi pada Route SIMKVI-CI
Buka `app/Config/Routes.php`. Sesuaikan proteksi halaman Anda:

```php
// Semua menu Dashboard wajib LOGIN
$routes->group('', ['filter' => 'auth'], function ($routes) {
    
    $routes->get('dashboard', 'Dashboard::index');

    // Menu Mahasiswa & Dosen (Bisa diakses Superadmin & Kaprodi)
    $routes->group('mahasiswa', ['filter' => 'group:superadmin,kaprodi'], function ($routes) {
        $routes->get('/', 'MahasiswaController::index');
        $routes->get('create', 'MahasiswaController::create');
        $routes->post('store', 'MahasiswaController::store');
    });

    // Menu Prodi (Hanya Superadmin)
    $routes->group('prodi', ['filter' => 'group:superadmin'], function ($routes) {
        $routes->get('/', 'ProdiController::index');
    });

    // Menu Users (Hanya Superadmin)
    $routes->group('users', ['filter' => 'group:superadmin'], function ($routes) {
        $routes->get('/', 'UserController::index');
    });
});
```

---

## 4. Penggunaan Otorisasi di Aplikasi Anda

### Kasus: Tombol "Tambah Mahasiswa"
Di file `app/Views/dashboard/mahasiswa/index.php`, kita hanya ingin Kaprodi dan Superadmin yang melihat tombol tambah.

```html
<?php if (auth()->user()->can('data.manage')): ?>
    <a href="/mahasiswa/create" class="btn btn-primary">Tambah Mahasiswa</a>
<?php endif; ?>
```
*Catatan: `can('data.manage')` akan mengecek ke dalam **Matrix** apakah user tersebut punya izin tersebut.*

---
i
## 5. Tips untuk Programmer Laravel
1. **Wildcards**: Simbol `*` di Matrix sangat sakti. `data.*` otomatis mencakup `data.view`, `data.create`, `data.delete`, dll.
2. **Sync Groups**: Di Controller, jika ingin mengganti role user:
   `$user->syncGroups('kaprodi');` (Ini mirip dengan `syncRoles` di Laravel Spatie).
3. **Helper**: Selalu gunakan `auth()->user()` untuk mengambil data user yang sedang aktif.

---
*Tutorial ini diperbarui untuk mencerminkan struktur SIMKVI-CI.*
