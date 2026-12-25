# Diseminasi Riset dan Visualisasi Data PKL 65

Aplikasi web untuk menyajikan hasil riset dalam bentuk data terstruktur, dokumen, dashboard, dan visualisasi interaktif. Terdiri dari halaman landing page, dashboard diseminasi, dan dashboard admin. 

Teknologi utama:

- Laravel 12 dan PHP 8.2+
- Inertia.js 2 dan Vue 3
- Vite 6 dan Tailwind CSS 4
- MySQL atau MariaDB
- ApexCharts dan Leaflet
- Spatie Laravel Permission
- Laravel Fortify dan Sanctum

## Gambaran Alur Aplikasi

Data utama tersusun dalam hierarki berikut:

```text
Riset
└── Topik
    └── Visualisasi
        ├── jenis visualisasi
        ├── data grafik
        ├── opsi grafik
        └── interpretasi
```

Alur pengguna aplikasi:

1. Pengguna membuka halaman publik untuk melihat hasil riset atau dokumen.
2. `PageController` membaca data riset, topik, dan visualisasi yang berstatus published.
3. Data diteruskan ke komponen Vue melalui Inertia.
4. Komponen grafik merender `chart_data` dan `chart_options` sesuai `type_code`.
5. Pengguna dengan role `Super Admin` atau `Riset User` dapat membuka dashboard terautentikasi.
6. `Riset User` dibatasi pada riset yang ditetapkan melalui kolom `riset_id` pada pengguna.

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer 2
- Node.js 18 atau lebih baru
- npm
- MySQL atau MariaDB
- Ekstensi PHP yang umum digunakan Laravel, termasuk `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, dan `gd`

Untuk Windows, Laragon, XAMPP, atau Larasail dapat digunakan sebagai lingkungan database dan web server.

## Instalasi Lokal

### 1. Masuk ke direktori proyek

### 2. Buat file konfigurasi

Salin `.env.example` menjadi `.env`. Pada PowerShell:

```powershell
Copy-Item .env.example .env
```

### 3. Pasang dependency

```powershell
composer install
npm install
```

### 4. Buat application key

```powershell
php artisan key:generate
```

### 5. Buat dan konfigurasi database

Buat database MySQL atau MariaDB, misalnya `diseminasi_pkl_65`, lalu sesuaikan `.env`:

```env
APP_NAME="Diseminasi Riset"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=diseminasi_pkl_65
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
```

Seluruh koneksi database, sesi, cache, dan queue menggunakan konfigurasi yang ada pada `.env`.

### 6. Jalankan migrasi dan seeder

```powershell
php artisan migrate
php artisan db:seed
```

Untuk membangun database dari awal pada lingkungan pengembangan:

```powershell
php artisan migrate:fresh --seed
```

Perintah tersebut menghapus seluruh data database. Jangan jalankan pada database produksi.

### 7. Jalankan aplikasi

Buka dua terminal.

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
npm run dev
```

Buka `http://127.0.0.1:8000`.

## Akun Pengembangan dari Seeder

Seluruh akun seed menggunakan password `password`.

| Email | Role | Riset |
|---|---|---|
| `admin@admin.com` | Super Admin | Semua riset |
| `riset1@gmail.com` | Riset User | Riset I: Ekonomi |
| `riset2@gmail.com` | Riset User | Riset II: Kependudukan |
| `riset5@gmail.com` | Riset User | Riset V: Big Data |

Akun tersebut hanya untuk pengembangan lokal. Sebelum deployment, ubah atau hapus akun seed dan password default.

Urutan seeder didefinisikan di `database/seeders/DatabaseSeeder.php`:

1. RoleSeeder
2. SettingSeeder
3. PermissionRoleSeeder
4. VisualizationTypeSeeder
5. RisetVisualizationSeeder
6. UserSeeder

## Struktur Penting

```text
app/
├── Actions/Fortify/       Implementasi autentikasi dan profile Fortify
├── Http/Controllers/      Request handler untuk halaman dan dashboard
├── Models/                Eloquent model dan relasi
├── Services/              Business service
└── Traits/                Trait reusable

routes/
├── web.php                Route halaman, autentikasi, dashboard, dan admin
├── api.php                Belum memiliki route API khusus
└── console.php            Artisan/console route

resources/
├── js/app.js              Entry Vue dan resolusi halaman Inertia
├── js/Pages/              Halaman Vue
├── js/Components/         Komponen reuse, termasuk chart dan leaflet
├── js/Layouts/            Layout halaman
└── css/app.css            Entry Tailwind dan CSS global

database/
├── migrations/            Skema tabel
├── seeders/               Data awal, role, riset, dan visualisasi
└── factories/             Factory data test

public/
├── geojson/               Data geografi untuk peta
├── sample-data/           Contoh data
└── build/                 Asset produksi hasil `npm run build`

tests/
├── Feature/               Pengujian perilaku aplikasi
└── Unit/                  Pengujian unit
```

## Route dan Modul

Route publik didefinisikan di `routes/web.php`:

- `/` menampilkan halaman beranda.
- `/hasil-riset` menampilkan hasil riset dan visualisasi.
- `/dokumen` menampilkan dokumen penelitian.

Route dashboard dan admin membutuhkan autentikasi serta role `Super Admin` atau `Riset User`:

- `/dashboard` menampilkan ringkasan diseminasi.
- `/admin/data` mengelola visualisasi dan topik.
- `/admin/history` menampilkan history aktivitas.
- `/admin/dashboard/...` menangani upload dan operasi data visualisasi.
- `/user/account` menampilkan halaman akun pengguna.

Aturan otorisasi juga diterapkan secara langsung pada controller. Pengguna `Riset User` tidak dapat mengedit atau memperbarui visualisasi milik riset lain meskipun memiliki route yang sesuai.

## Komponen dan Data Visualisasi

Komponen utama Vue berada di `resources/js/Components/Charts/`:

- `ApexBarChart.vue`
- `ApexLineChart.vue`
- `ApexAreaChart.vue`
- `ApexPieChart.vue`
- `ApexDonutChart.vue`
- `ApexHistogramChart.vue`
- `ApexBoxPlotChart.vue`
- `ApexPopulationPyramidChart.vue`
- `LeafletMap.vue`
- Komponen chart lain sesuai jenis pada `VisualizationTypeSeeder`

Pemetaan halaman Inertia dilakukan secara dinamis oleh `resources/js/app.js`. Nama halaman yang dikirim dari controller harus sama dengan path relatif di `resources/js/Pages/`, misalnya `Dashboard` -> `resources/js/Pages/Dashboard.vue`.

Model data utama:

- `Riset`
- `Topic`
- `Visualization`
- `VisualizationType`
- `Document`
- `Setting`
- `LoginHistory`

Model `Visualization` menyimpan `chart_data` dan `chart_options` sebagai array JSON. Saat menambah tipe grafik baru, sinkronkan perubahan pada:

1. Seeder atau migration data tipe visualisasi.
2. Model dan controller yang menerima input grafik.
3. Komponen chart Vue.
4. Komponen pemilih tipe pada halaman admin.

## Pengembangan Frontend

Perintah yang tersedia:

```powershell
npm run dev
npm run build
npm run lint
npm run format
```

Gunakan alias `@` untuk mengakses direktori `resources/js`, misalnya:

```js
import ChartWidget from '@/Components/Widgets/ChartWidget.vue'
```

Asset produksi dibangun ke `public/build/`.

## Pengembangan Backend

Setelah mengubah struktur database:

```powershell
php artisan make:migration nama_perubahan
php artisan migrate
```

Setelah membuat kode baru:

```powershell
php artisan make:model NamaModel -m
php artisan make:controller NamaController
php artisan make:seeder NamaSeeder
```

Untuk memeriksa route:

```powershell
php artisan route:list
php artisan route:list --path=admin
```

Untuk membuka terminal Laravel:

```powershell
php artisan tinker
```

## Testing

Pengujian menggunakan Pest dan PHPUnit:

```powershell
./vendor/bin/pest
```

Menjalankan satu file:

```powershell
./vendor/bin/pest tests/Feature/AdminSettingControllerTest.php
```

Menjalankan test dan coverage:

```powershell
./vendor/bin/pest --coverage
```

Tambahkan test Feature untuk route/controller yang mengubah database atau autentikasi. Tambahkan test Unit untuk logika murni yang tidak bergantung pada request HTTP.

## Konfigurasi Tambahan

Typesense tersedia sebagai adapter pencarian dan dapat dikonfigurasi melalui `.env`:

```env
SCOUT_DRIVER=typesense
TYPESENSE_API_KEY=
TYPESENSE_HOST=localhost
TYPESENSE_PORT=8108
TYPESENSE_PROTOCOL=http
TYPESENSE_SEARCH_ONLY_KEY=
```

Untuk peta choropleth, data geografi disimpan di `public/geojson/` dan contoh file dapat ditemukan di `public/sample-data/`.

## Build Produksi

```powershell
npm run build
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan konfigurasi production memiliki:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-aplikasi.example
```

Gunakan kredensial database production yang terpisah, aktifkan HTTPS, dan jangan commit file `.env`.

## Troubleshooting

### Port Laravel sudah digunakan

```powershell
php artisan serve --port=8001
```

Sesuaikan `APP_URL` dan URL Vite bila perlu.

### Cache atau konfigurasi lama

```powershell
php artisan optimize:clear
```

Atau jalankan perintah individual:

```powershell
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Dependency frontend bermasalah

Hapus folder dependency secara terarah, pasang ulang, lalu jalankan ulang Vite:

```powershell
Remove-Item -Recurse -Force node_modules
npm install
npm run dev
```

### Database perlu di-reset saat pengembangan

```powershell
php artisan migrate:fresh --seed
```

Gunakan hanya pada database lokal atau database yang boleh dihapus.
