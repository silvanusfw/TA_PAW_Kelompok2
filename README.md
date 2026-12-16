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
