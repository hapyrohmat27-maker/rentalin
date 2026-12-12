# Lembar Pengujian RENTALIN

Isi kolom **Hasil aktual** dan **Status** berdasarkan praktik Anda sendiri di XAMPP.
Kolom **Hasil yang diharapkan** adalah acuan, bukan hasil pengujian.

Data awal: import ulang `database/rental_alat.sql`. Tarif denda awal Rp20.000/hari.

| No | Skenario | Langkah | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| 1 | Tambah alat | Data Alat > Tambah alat, isi data valid | Notifikasi sukses, alat muncul di daftar, stok tersedia = stok total | | |
| 2 | Edit alat | Edit harga atau stok alat | Data berubah, notifikasi sukses | | |
| 3 | Hapus alat | Hapus alat yang belum pernah disewa | Alat terhapus. Alat yang pernah disewa ditolak dengan pesan | | |
| 4 | Transaksi penyewaan | Sewa Bor Listrik 2 unit, 1 Des s.d. 4 Des 2026 | Durasi 3 hari, total Rp210.000 (35.000 × 3 × 2), stok tersedia 5 menjadi 3 | | |
| 5 | Stok tidak tersedia | Sewa melebihi stok tersedia | Ditolak dengan pesan stok tidak mencukupi, tidak ada data tersimpan | | |
| 6 | Tanggal bertabrakan | Sewa alat yang unitnya sudah habis pada periode beririsan | Ditolak dengan pesan stok tidak mencukupi | | |
| 7 | Pengembalian | Proses pengembalian transaksi no. 4 | Status menjadi selesai, muncul di riwayat pengembalian | Transaksi TRX-20261212-002 diproses dan muncul di Riwayat Pengembalian dengan pesan "berhasil". Transaksi tidak lagi muncul di daftar penyewaan aktif | Berhasil |
| 8 | Biaya sewa | Periksa detail transaksi no. 4 | Rp210.000 | | |
| 9 | Denda keterlambatan | Kembalikan transaksi no. 4 pada 6 Des 2026 | Terlambat 2 hari, denda Rp40.000, total Rp250.000 | Dikembalikan 12 Des 2026 (rencana 4 Des): terlambat 8 hari, denda Rp 160.000 (8 × Rp 20.000), total Rp 370.000. Tanggal berbeda dari langkah di lembar, rumus tetap sesuai | Berhasil |
| 10 | Stok kembali | Cek Data Alat setelah no. 7 atau 9 | Stok tersedia Bor Listrik kembali 5 | Stok Bor Listrik kembali 5 / 5 setelah pengembalian | Berhasil |

## Catatan tambahan
- Validasi: tanggal kembali sama dengan atau lebih awal dari tanggal sewa harus ditolak.
- Pengembalian pada transaksi yang sama dua kali harus ditolak.
- Ubah tarif denda di halaman Pengembalian, lalu pastikan transaksi berikutnya memakai tarif baru.
