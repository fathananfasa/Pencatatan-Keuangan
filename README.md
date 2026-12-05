# Moneyflow

Moneyflow adalah aplikasi laporan keuangan pribadi berbasis Laravel yang membantu pengguna mencatat pemasukan dan pengeluaran melalui ketikan atau suara, lalu memahami pola pengeluaran bulanan.

## Fitur

- Pencatatan pemasukan dan pengeluaran secara manual.
- Input suara bahasa Indonesia (`id-ID`) dengan kartu konfirmasi sebelum disimpan.
- Parser nominal, tanggal, jenis transaksi, kategori, dan catatan.
- Dua belas kategori bawaan serta kategori custom dengan sinonim.
- Dashboard bulanan dengan saldo, transaksi terbaru, dan grafik Chart.js.
- Laporan pemasukan/pengeluaran per kategori dengan perbandingan bulan sebelumnya.
- Navigasi mobile dan manifest PWA.
- Isolasi data dan otorisasi per pengguna.

## Prasyarat

- PHP 8.3 atau lebih baru.
- Composer.
- PostgreSQL 18 atau kompatibel.
- Node.js 20 atau lebih baru dan npm.
- Ekstensi PHP yang dibutuhkan Laravel, termasuk `pdo_pgsql` untuk PostgreSQL.

## Instalasi

1. Clone repository lalu masuk ke direktori proyek.

2. Install dependency PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Buat file konfigurasi lokal tanpa membagikan isinya:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows, salin `.env.example` menjadi `.env` secara manual bila `cp` tidak tersedia.

4. Buat database PostgreSQL secara lokal, lalu isi konfigurasi database di `.env`. Contoh nilai yang aman untuk dokumentasi:

   ```dotenv
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=moneyflow
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```

   `DB_PASSWORD` di atas sengaja kosong sebagai contoh. Jangan menaruh password nyata, token, atau credential di README, commit, issue, atau chat.

5. Jalankan migration dan seeder:

   ```bash
   php artisan migrate --seed
   ```

6. Build frontend:

   ```bash
   npm run build
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Untuk pengembangan frontend dengan hot reload, gunakan `npm run dev` di terminal terpisah.

## Input suara

Input suara memakai Web Speech API browser dan tidak membutuhkan API key. Gunakan Chrome, Edge, atau Safari modern. Browser biasanya mensyaratkan HTTPS atau `localhost` agar mikrofon dapat digunakan.

Setelah berbicara, selalu periksa nominal, kategori, tanggal, dan catatan pada kartu konfirmasi sebelum menyimpan.

## Meningkatkan pengenalan kategori

Buka halaman **Kategori**, pilih kategori yang sesuai, lalu tambahkan sinonim yang sering kamu ucapkan. Pisahkan sinonim dengan koma, misalnya:

```text
kucing, makanan kucing, vet
```

Sinonim akan dinormalisasi menjadi huruf kecil dan digunakan oleh parser voice.

## Pengujian dan pemeriksaan

```bash
php artisan test
vendor/bin/pint --test
npm run build
```

Pengembangan saat ini menggunakan SQLite untuk test otomatis. PostgreSQL tetap menjadi database target aplikasi dan perlu diverifikasi pada mesin lokal setelah role serta database PostgreSQL dikonfigurasi.

## Lisensi

Moneyflow menggunakan lisensi MIT.
