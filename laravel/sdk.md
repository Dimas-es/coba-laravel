# Panduan Integrasi LogNest SDK (Laravel)

LogNest SDK untuk Laravel memungkinkan Anda menghubungkan dan memantau aplikasi Laravel secara *real-time* langsung dari *dashboard* LogNest. SDK ini dirancang agar terintegrasi penuh dengan ekosistem logging bawaan Laravel (Monolog) serta memantau lalu lintas secara otomatis (Auto-Instrumentation).

Fitur ini otomatis memantau:
1. **Lalu Lintas Masuk (Incoming Requests)**: Mengukur waktu respons, rute URL yang diakses, serta status code HTTP menggunakan Middleware global. Jika status code `>= 400`, status perangkat otomatis berubah menjadi **ERROR** di LogNest.
2. **Lalu Lintas Keluar (Outgoing HTTP Requests)**: Mencegat pemanggilan API keluar yang dilakukan menggunakan Laravel HTTP Client (`Http::get()`, dsb.) untuk mencatat status respons.
3. **Perekaman Exception Otomatis**: Menangkap semua *Fatal Error* atau *Unhandled Exception* yang terjadi di aplikasi Anda dan mengirimkan detail error beserta *stack trace* secara otomatis.

---

## 📋 Prasyarat

1. **PHP** versi 8.1 atau lebih baru.
2. **Laravel** versi 10 atau 11 ke atas.
3. **API URL LogNest**: Menunjuk ke alamat IP/Domain backend LogNest Anda.
4. **API Key**: Dapatkan API Key unik dari menu **Deployments** di *dashboard* LogNest.

---

## 📦 1. Instalasi

Untuk menginstal SDK lokal ini ke dalam proyek Laravel Anda, Anda bisa menggunakan fitur repository tipe `path` milik Composer.

1. Letakkan folder `sdk-laravel` di dalam direktori proyek Anda (misalnya di folder `packages/lognest-sdk-laravel`).
2. Daftarkan path tersebut di dalam file `composer.json` proyek Laravel Anda:

```json
"repositories": [
    {
        "type": "path",
        "url": "./packages/lognest-sdk-laravel"
    }
],
```

3. Jalankan perintah instalasi berikut di terminal proyek Laravel Anda:

```bash
composer require lognest/sdk-laravel
```

*Laravel akan mendeteksi Service Provider secara otomatis menggunakan Package Discovery.*

---

## ⚙️ 2. Persiapan Environment Variables

Tambahkan konfigurasi *credentials* LogNest Anda ke dalam file `.env` proyek Laravel:

```env
LOGNEST_API_URL=http://<IP_Atau_Domain_LogNest>:8000
LOGNEST_API_KEY=LGN-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

---

## 🚀 3. Integrasi Logging Channel (Monolog)

Untuk mengirim log manual (seperti `Log::info()` atau `Log::error()`) dan menangkap semua error/exception aplikasi secara otomatis, daftarkan *channel* LogNest ke dalam file konfigurasi **`config/logging.php`** proyek Anda.

### Langkah 1: Daftarkan Channel `lognest`
Tambahkan konfigurasi berikut ke dalam array `channels` di `config/logging.php`:

```php
'channels' => [
    // ... channel lainnya ...

    'lognest' => [
        'driver' => 'lognest',
        'level' => 'debug',
    ],
],
```

### Langkah 2: Masukkan ke dalam Channel `stack`
Agar LogNest merekam semua aktivitas utama bersama log lokal (file log harian), masukkan channel `lognest` ke dalam channel `stack` bawaan Anda:

```php
'channels' => [
    'stack' => [
        'driver' => 'stack',
        'channels' => ['single', 'lognest'], // Tambahkan 'lognest' di sini
        'ignore_exceptions' => false,
    ],
    // ...
]
```

---

## ⚡ 4. Penggunaan

### Pemantauan Otomatis (Zero-Code)
Setelah langkah-langkah di atas selesai:
- **Trafik HTTP Masuk** akan otomatis terpantau tanpa penulisan kode tambahan.
- **Trafik HTTP Keluar** (panggilan HTTP Client Laravel) otomatis tercatat.
- **Exception/Error 500** otomatis terkirim beserta *stack trace* lengkap karena Laravel Monolog menyalurkannya ke channel `lognest` saat mendeteksi unhandled error.

### Log Manual
Anda juga tetap bisa mengirimkan log manual menggunakan *facade* `Log` bawaan Laravel:

```php
use Illuminate\Support\Facades\Log;

// Mengirim log info biasa
Log::channel('lognest')->info('Sinkronisasi data katalog berhasil dijalankan.');

// Mengirim log error dengan context tambahan
Log::error('Gagal menghubungkan ke payment gateway.', [
    'gateway' => 'stripe',
    'transaction_id' => 'TX-90210'
]);
```

---

## 🛠️ 5. Kustomisasi Konfigurasi (Opsional)

Jika Anda ingin mengkustomisasi pengaturan SDK (misal mematikan auto-instrumentation tertentu), Anda dapat mem-publish file konfigurasi:

```bash
php artisan vendor:publish --tag=lognest-config
```

Ini akan menghasilkan file **`config/lognest.php`** yang dapat Anda edit sesuai kebutuhan.
