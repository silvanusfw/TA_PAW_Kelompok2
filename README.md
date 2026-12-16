# TA_PAW_Kelompok2

Anggota Kelompok 2 (Ica):

- Fransiska Farica Augustin Giri / 240712755
- Silvanus Febrianesha Widyatama / 240712992
- Emanita Chatarina Br Ginting / 240712813
- Yoel Lanang Seto Utomo / 240712782

## Fitur D - Pesanan Kedaluwarsa

Pesanan dengan status menunggu bayar memiliki batas waktu pembayaran 
selama 15 menit sejak pesanan dibuat. 
Jika batas waktu terlewati, pesanan otomatis dibatalkan dan 
stok tiket dikembalikan. 
Alasan pembatalan ditampilkan pada daftar pesanan.

### Cara Menjalankan

Jalankan perintah berikut pada terminal tambahan di folder `tiketwar`:

```bash
php artisan schedule:work
```

Sistem akan memeriksa pesanan kedaluwarsa setiap satu menit.

### Cara Demonstrasi

1. Buat pesanan dengan status menunggu bayar.
2. Tunggu 15 menit atau ubah `created_at` pesanan melalui
   phpMyAdmin agar melewati batas waktu pembayaran.
3. Tunggu pengecekan otomatis atau jalankan `php artisan schedule:run`.
4. Periksa status pesanan, alasan pembatalan, dan pengembalian stok.

Batas waktu pembayaran dapat diubah melalui `config/tiketwar.php`.

## Fitur H - Poster Konser

Penambahan data konser baru mewajibkan pengunggahan berkas poster 
dengan format PNG, JPG, atau JPEG (maksimal 2 MB), sedangkan 
pengubahan data konser bersifat opsional untuk mengganti poster. 
Berkas poster disimpan ke folder `foto_poster` pada disk `public`, 
file lama dihapus otomatis saat poster diganti atau konser dihapus, 
serta tersedia poster bawaan di `public/images/foto_poster/default-poster.jpg` 
jika poster tidak tersedia.

### Cara Menjalankan

Jalankan perintah berikut pada terminal di folder `tiketwar` untuk 
menghubungkan penyimpanan publik dan menjalankan migrasi kolom poster:

```bash
php artisan storage:link
php artisan migrate
