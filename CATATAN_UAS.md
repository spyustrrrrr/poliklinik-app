# Catatan Pengerjaan UAS – Capstone Poliklinik

## Cara menjalankan perubahan ini
```bash
composer require maatwebsite/excel barryvdh/laravel-dompdf
php artisan migrate          # menambah kolom `stok` di tabel obat
```
Ekstensi PHP yang dibutuhkan Laravel Excel: `zip`, `gd`, `xml`, `mbstring`.
Setelah migrate, semua obat lama bernilai stok 0 -> isi stok lewat Admin > Manajemen Obat > Edit.

## Fitur yang ditambahkan
| Fitur | File utama |
|---|---|
| Riwayat Pendaftaran Poli (pasien) | `Pasien/RiwayatPendaftaranController`, `views/pasien/riwayat/*`, route `pasien.riwayat.*` |
| Export Excel & PDF Dokter/Pasien/Obat | `Admin/ExportController`, `app/Exports/*`, `views/admin/exports/*`, route `export.*` |
| Ganti password semua role | `ProfileController`, `views/profile/edit.blade.php`, route `profile.*` |
| Kolom stok obat | migrasi `add_stok_to_obat_table`, `ObatController`, view obat |
| Pengurangan stok saat periksa | `Dokter/PeriksaPasienController@store` (DB transaction + lockForUpdate) |

## Alur logika (untuk presentasi)
1. Pasien daftar poli -> `daftar_poli` (no antrian = jumlah pendaftar di jadwal + 1).
2. Dokter buka Periksa Pasien -> pilih obat + catatan -> simpan.
3. Di dalam satu transaksi: cek stok >= 1 -> buat `periksa` -> buat `detail_periksa` -> `stok - 1`.
   Biaya = total harga obat (dihitung server) + jasa dokter Rp150.000.
4. Status pemeriksaan diturunkan dari relasi: ada baris `periksa` = "Sudah Diperiksa", tidak ada = "Belum Diperiksa".
5. Pasien melihat riwayat; tombol Detail hanya muncul jika sudah diperiksa.

## Relasi database
users(1)-(N)jadwal_periksa(1)-(N)daftar_poli(1)-(1)periksa(1)-(N)detail_periksa(N)-(1)obat ; poli(1)-(N)users (dokter)

## Perbaikan kecil di kode lama
- Header menampilkan `user->nama` (sebelumnya `name`, kolom tidak ada).
- Pesan error login memakai key `email` yang benar.
- Edit pasien: password boleh kosong (sebelumnya wajib diisi ulang).
- Periksa pasien: biaya tidak lagi dipercaya dari form, dokter hanya bisa memeriksa pendaftaran di jadwalnya sendiri.
