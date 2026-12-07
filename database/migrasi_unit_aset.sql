
USE db_peminjaman_barang;

-- Menambahkan barcode produk dari pabrik
ALTER TABLE barang
ADD COLUMN barcode_pabrik VARCHAR(50) NULL
AFTER kode_barang;

-- Tabel identitas setiap unit aset
CREATE TABLE unit_barang (
    id_unit INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT NOT NULL,
    kode_aset VARCHAR(30) NOT NULL UNIQUE,
    nomor_seri VARCHAR(100) NULL,
    tahun_perolehan YEAR NULL,
    lokasi VARCHAR(100) NULL,
    kelompok_meja VARCHAR(50) NULL,

    kondisi ENUM(
        'baik',
        'rusak_ringan',
        'rusak_berat'
    ) DEFAULT 'baik',

    status ENUM(
        'tersedia',
        'dipinjam',
        'rusak',
        'hilang'
    ) DEFAULT 'tersedia',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_unit_barang
    FOREIGN KEY (id_barang)
    REFERENCES barang(id_barang)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- Relasi transaksi dengan unit yang dipinjam
CREATE TABLE detail_peminjaman (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_peminjaman INT NOT NULL,
    id_unit INT NOT NULL,

    FOREIGN KEY (id_peminjaman)
    REFERENCES peminjaman(id_peminjaman),

    FOREIGN KEY (id_unit)
    REFERENCES unit_barang(id_unit)
);
