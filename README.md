# TA_PAW_Kelompok2

Anggota Kelompok 2 (Ica):

- Fransiska Farica Augustin Giri / 240712755
- Silvanus Febrianesha Widyatama / 240712992
- Emanita Chatarina Br Ginting / 240712813
- Yoel Lanang Seto Utomo / 240712782

## Fitur B - Venue dan Genre

Setiap konser terhubung dengan satu Venue dan satu Genre. Admin dapat mengelola data Venue dan Genre melalui fitur tambah, lihat, ubah, dan hapus. Venue atau Genre yang masih digunakan oleh konser tidak dapat dihapus dan sistem menampilkan pesan penolakan.

Pengunjung dapat memfilter konser berdasarkan Venue dan Genre, serta mencari konser berdasarkan nama. Filter dan pencarian dapat digunakan secara bersamaan. Daftar konser dilengkapi pagination yang tetap mempertahankan filter dan pencarian ketika berpindah halaman. Informasi Venue dan Genre juga ditampilkan pada daftar dan detail konser.

### Cara Menjalankan

Jalankan perintah berikut pada terminal di folder `tiketwar` untuk menjalankan migrasi tabel Venue, Genre, dan relasi pada tabel konser:

```bash
php artisan migrate
```

Untuk membangun ulang database dan mengisi datanya sesuai Seeder
```bash
php artisan migrate:fresh --seed
```

### Cara Demonstrasi

1. Login sebagai admin.
2. Buka menu Venue dan Genre, kemudian coba tambah, ubah, dan hapus data.
3. Tambahkan Venue dan Genre pada data konser.
4. Buka daftar konser dan coba gunakan filter Venue, filter Genre, serta pencarian nama secara bersamaan.
5. Pindah halaman untuk memastikan filter dan pencarian tetap dipertahankan.
6. Buka detail konser untuk melihat informasi Venue dan Genre.
7. Coba hapus Venue atau Genre yang masih digunakan oleh konser untuk memastikan sistem menolak penghapusan dan menampilkan pesan yang sesuai.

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
```


## Fitur G - Riwayat Pesanan

Pelanggan dapat melihat detail dan status pesanan tanpa melakukan login
dengan memasukkan kode pesanan. Setiap pesanan baru, termasuk data dari
seeder, memiliki kode unik yang terdiri dari 16 karakter alfanumerik,
tidak berurutan, dan tidak mudah ditebak. Sistem hanya menampilkan
informasi pesanan yang sesuai dengan kode yang dimasukkan. Jika kode
tidak ditemukan, sistem menampilkan pesan "Pesanan tidak ditemukan".

### Cara Menjalankan

Jalankan perintah berikut pada terminal di folder `tiketwar`:

```bash
php artisan migrate
php artisan serve
```

Jalankan perintah berikut pada terminal tambahan di folder `tiketwar-react`:

```bash
npm run dev
```

### Cara Demonstrasi

1. Buat pesanan baru melalui Laravel atau gunakan pesanan yang sudah
   tersedia pada database.
2. Salin kode pesanan dari daftar pesanan admin.
3. Buka aplikasi React dan pilih menu Riwayat Pesanan.
4. Masukkan kode pesanan, kemudian klik tombol Cari Pesanan.
5. Periksa kesesuaian detail dan status pesanan yang ditampilkan.
6. Masukkan kode lain yang tidak tersedia untuk memastikan sistem
   menampilkan pesan "Pesanan tidak ditemukan".

### Kebijakan Keamanan

Kode pesanan bersifat unik dan case-sensitive. Pencarian dibatasi
maksimal 10 request per menit berdasarkan alamat IP untuk mengurangi
risiko brute-force. API tidak menampilkan informasi pribadi pelanggan
maupun data pesanan lainnya, serta menggunakan header
`Cache-Control: no-store` untuk mencegah penyimpanan respons pada cache.

Endpoint pencarian: `POST /api/riwayat-pesanan`.
