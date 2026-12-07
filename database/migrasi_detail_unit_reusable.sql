USE db_peminjaman_barang;

-- Unit aset dapat muncul pada lebih dari satu transaksi peminjaman dari waktu ke waktu.
ALTER TABLE detail_peminjaman
    DROP INDEX uq_unit_peminjaman,
    ADD INDEX idx_detail_id_unit (id_unit);
