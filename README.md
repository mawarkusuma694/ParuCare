# ParuCare

Aplikasi web untuk manajemen kesehatan paru dan TBC (Tuberculosis) yang membantu pengguna dalam screening gejala, reminder minum obat, konsultasi dengan petugas kesehatan, edukasi, dan pemantauan perkembangan pengobatan.

## Fitur Utama

1. **Cek Gejala Mandiri (Self-Screening)**
   - Pengguna menjawab pertanyaan tentang durasi batuk dan gejala lain
   - Aplikasi memberikan hasil: Risiko Rendah / Risiko Sedang / Risiko Tinggi
   - Memberikan saran kapan harus ke Puskesmas

2. **Reminder Minum Obat (Obat TBC 6 Bulan)**
   - Pengingat harian untuk minum obat TBC
   - Alarm jika lupa minum obat
   - Tracking progres pengobatan harian

3. **Telekonsultasi / Chat dengan Petugas Kesehatan**
   - Fitur konsultasi ringan
   - **Terhubung ke WhatsApp** untuk konsultasi langsung
   - Kirim keluhan atau bertanya gejala

4. **Fitur Edukasi TBC**
   - Cara penularan
   - Cara pencegahan
   - Mitos & Fakta
   - Video edukasi singkat
   - Cara etika batuk yang benar

5. **Lokasi Faskes / Puskesmas Terdekat**
   - Menampilkan lokasi pelayanan TBC
   - Jam buka dan nomor kontak
   - Rekomendasi tempat pemeriksaan dahak / rontgen

6. **Pemantauan Perkembangan Pasien (Treatment Dashboard)**
   - Status 6 bulan pengobatan
   - Progress bulan ke berapa
   - Tanda bahaya yang harus diperhatikan
   - Lembar kendali (monitoring sheet)

## Teknologi

- **Framework**: Laravel 12
- **Frontend**: Tailwind CSS 4
- **Database**: MySQL
- **PHP**: 8.2+

## Instalasi

1. Clone repository
```bash
git clone [repository-url]
cd ParuCare
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=parucare
DB_USERNAME=root
DB_PASSWORD=
```

5. **Konfigurasi WhatsApp** (Penting!)
Tambahkan di file `.env`:
```env
WHATSAPP_NUMBER=6281234567890
```
**Format nomor**: Tanpa tanda `+`, contoh: `6281234567890` (untuk nomor +62 812-3456-7890)

6. Jalankan migrasi
```bash
php artisan migrate
```

7. Build assets
```bash
npm run build
# atau untuk development
npm run dev
```

8. Jalankan server
```bash
php artisan serve
```

## Konfigurasi WhatsApp

Untuk mengaktifkan fitur konsultasi via WhatsApp:

1. Buka file `.env`
2. Tambahkan atau edit baris berikut:
```env
WHATSAPP_NUMBER=6281234567890
```
3. Ganti `6281234567890` dengan nomor WhatsApp petugas kesehatan (format: tanpa +, tanpa spasi, tanpa tanda hubung)
4. Simpan file dan refresh aplikasi

**Contoh format nomor:**
- Nomor: +62 812-3456-7890
- Format di .env: `6281234567890`

## Struktur Database

- `users` - Data pengguna
- `screenings` - Hasil screening gejala
- `medications` - Data pengobatan
- `medication_logs` - Log minum obat
- `consultations` - Data konsultasi
- `consultation_messages` - Pesan konsultasi
- `education_contents` - Konten edukasi
- `faskes` - Data fasilitas kesehatan
- `treatments` - Data pengobatan dan monitoring

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
