# Inventaris Aset Sekolah

Aplikasi inventaris dan peminjaman barang untuk SMK PGRI 2 Ponorogo. Aplikasi menggunakan PHP, MySQL, Bootstrap, dan `mysqli`.

## Fitur

- **Admin:** mengelola data barang, stok, kondisi, kategori, dan barcode; memproses peminjaman; melihat ringkasan inventaris.
- **Petugas:** menyetujui atau menolak pengajuan, mencatat pengembalian, kondisi barang, dan denda.
- **Peminjam:** mengajukan barang dan melihat riwayat peminjaman.
- **Barcode:** mencetak label per jenis barang sebanyak stok yang tersedia. Kode label dibuat unik dengan format seperti `BRG-001-U0001`, `BRG-001-U0002`, dan seterusnya. Memindai kode menampilkan detail barang dan stok.
- **Pemindaian:** mendukung barcode Code 128 dan input kode secara manual.

## Menjalankan di XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\inventaris-aset`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Siapkan database `db_peminjaman_barang` beserta tabel utama dan data awal. Struktur database utama tidak disertakan dalam repo ini; file di folder `database` hanya berisi migrasi fitur unit aset lama.
4. Sesuaikan koneksi database di [config/database.php](config/database.php) jika username, password, host, atau nama database berbeda.
5. Buka `http://localhost/inventaris-aset/` di browser.

Database yang dipakai aplikasi mencakup tabel `users`, `barang`, `kategori`, `peminjaman`, `pengembalian`, dan `log_aktivitas`. Alur transaksi juga memakai trigger database untuk mencatat aktivitas dan memperbarui stok. Pulihkan database proyek yang sudah memiliki struktur tersebut sebelum menjalankan aplikasi.

## Akun awal

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin1234` |
| Petugas | `petugas1` | `petugas1234` |
| Peminjam | `siswa1` atau `siswa2` | `siswa1234` |

Password disimpan dalam bentuk hash. Ganti password awal sebelum aplikasi digunakan di luar komputer lokal.

## Alur stok dan barcode

Stok pada data barang adalah jumlah yang tersedia. Saat peminjaman disetujui, stok berkurang. Saat barang dikembalikan, trigger database menambahkan jumlah yang kembali, lalu aplikasi menyesuaikan stok jika barang dilaporkan rusak.

Halaman **Barcode Barang** menampilkan kartu per jenis barang. Pilih **Cetak jenis ini** untuk mencetak sejumlah label sesuai stok barang tersebut, atau **Cetak semua jenis** untuk mencetak semua stok. Kode barcode menggunakan kode barang ditambah nomor urut, misalnya `BRG-001-U0001`. Label sejenis memiliki kode yang berbeda.

Ukuran label adalah **25 × 5 cm, landscape**. Di dialog cetak, pilih ukuran kertas khusus **250 × 50 mm** dan skala **100%**. Gambar barcode dibuat melalui layanan BWIP-JS online, sehingga perlu koneksi internet saat halaman label dibuka dan dicetak. Pemindaian kamera memerlukan izin browser; gunakan localhost atau HTTPS.

## Struktur halaman

- `admin/` — dashboard admin, pengelolaan barang, daftar peminjaman, dan cetak barcode.
- `petugas/` — dashboard petugas, persetujuan peminjaman, dan pengembalian.
- `peminjam/` — dashboard peminjam, formulir pengajuan, dan riwayat.
- `scan/` — pemindai barcode dan halaman detail barang.
- `config/` — koneksi database dan helper aplikasi.
- `partials/` — layout dan navigasi bersama.
- `shared/` — proses transaksi yang digunakan admin dan petugas.

Halaman pengelolaan unit aset sudah tidak dipakai di antarmuka. File migrasi unit aset lama tetap disimpan sebagai referensi dan tidak diperlukan untuk alur barcode saat ini.
