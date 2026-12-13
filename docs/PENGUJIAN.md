# Lembar Pengujian RENTALIN

Isi kolom **Hasil aktual** dan **Status** berdasarkan praktik Anda sendiri di XAMPP.
Kolom **Hasil yang diharapkan** adalah acuan, bukan hasil pengujian.

Data awal: import ulang `database/rental_alat.sql`. Tarif denda awal Rp20.000/hari.

| No | Skenario | Langkah | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| 1 | Tambah alat | Data Alat > Tambah alat, isi data valid | Notifikasi sukses, alat muncul di daftar, stok tersedia = stok total | Alat "tangga lipat" tersimpan (ID 8, stok 2/2, Rp 25.000) dan muncul di daftar, stok tersedia = stok total | Berhasil |
| 2 | Edit alat | Edit harga atau stok alat | Data berubah, notifikasi sukses | Harga "tangga lipat" diubah ke Rp 30.000, muncul notifikasi "berhasil diperbarui" dan daftar menampilkan harga baru | Berhasil |
| 3 | Hapus alat | Hapus alat yang belum pernah disewa | Alat terhapus. Alat yang pernah disewa ditolak dengan pesan | "tangga lipat" (belum pernah disewa) terhapus dengan notifikasi sukses. "Gergaji Mesin" (pernah disewa) ditolak dengan pesan agar statusnya diubah menjadi Nonaktif | Berhasil |
| 4 | Transaksi penyewaan | Sewa Bor Listrik 2 unit, 1 Des s.d. 4 Des 2026 | Durasi 3 hari, total Rp210.000 (35.000 × 3 × 2), stok tersedia 5 menjadi 3 | Transaksi TRX-20261212-002 tersimpan (penyewa "budi uji"), durasi 3 hari, total Rp 210.000, stok Bor Listrik berubah dari 5/5 menjadi 3/5 | Berhasil |
| 5 | Stok tidak tersedia | Sewa melebihi stok tersedia | Ditolak dengan pesan stok tidak mencukupi, tidak ada data tersimpan | Sewa Bor Listrik 10 unit (stok 3) ditolak dengan pesan "Stok Bor Listrik tidak mencukupi. Tersedia saat ini: 3 unit." Daftar transaksi tidak bertambah | Berhasil |
| 6 | Tanggal bertabrakan | Sewa alat yang unitnya sudah habis pada periode beririsan | Ditolak dengan pesan stok tidak mencukupi | Sewa Bor Listrik 4 unit (02 s.d. 03 Des 2026, beririsan dengan transaksi no. 2) ditolak dengan pesan stok tidak mencukupi (tersedia 3 unit). Penolakan berdasarkan stok saat ini, sesuai perilaku stok di README | Berhasil |
| 7 | Pengembalian | Proses pengembalian transaksi no. 4 | Status menjadi selesai, muncul di riwayat pengembalian | Transaksi TRX-20261212-002 diproses dan muncul di Riwayat Pengembalian dengan pesan "berhasil". Transaksi tidak lagi muncul di daftar penyewaan aktif | Berhasil |
| 8 | Biaya sewa | Periksa detail transaksi no. 4 | Rp210.000 | Detail TRX-20261212-002 menampilkan biaya sewa Rp 210.000 (Rp 35.000 × 3 hari × 2 unit) | Berhasil |
| 9 | Denda keterlambatan | Kembalikan transaksi no. 4 pada 6 Des 2026 | Terlambat 2 hari, denda Rp40.000, total Rp250.000 | Dikembalikan 12 Des 2026 (rencana 4 Des): terlambat 8 hari, denda Rp 160.000 (8 × Rp 20.000), total Rp 370.000. Tanggal berbeda dari langkah di lembar, rumus tetap sesuai | Berhasil |
| 10 | Stok kembali | Cek Data Alat setelah no. 7 atau 9 | Stok tersedia Bor Listrik kembali 5 | Stok Bor Listrik kembali 5 / 5 setelah pengembalian | Berhasil |
| 11 | Validasi stok | Sewa Speaker Portable 99 unit (stok tersedia 6) | Ditolak dengan pesan stok tidak mencukupi | Ditolak: "Stok Speaker Portable tidak mencukupi. Tersedia saat ini: 6 unit." Tidak ada transaksi baru | Berhasil |
| 12 | Validasi jumlah | Sewa Speaker Portable dengan jumlah unit 0 | Ditolak dengan pesan jumlah minimal 1 | Ditolak: "Jumlah unit minimal 1." Tidak ada transaksi baru | Berhasil |
| 13 | Validasi tanggal | Sewa Speaker Portable dengan tanggal sewa 13 Des 2026 dan rencana kembali 10 Des 2026 | Ditolak dengan pesan durasi minimal 1 hari | Ditolak: "Tanggal pengembalian harus setelah tanggal penyewaan (durasi minimal 1 hari)." Tidak ada transaksi baru | Berhasil |
| 14 | Keamanan input | Sewa Speaker Portable dengan nama penyewa `<b>tes</b>` | Nama tersimpan dan tampil sebagai teks biasa, bukan huruf tebal | Transaksi TRX-20261213-002 tersimpan, kolom Penyewa di halaman detail menampilkan teks <b>tes</b> apa adanya tanpa huruf tebal | Berhasil |

## Catatan tambahan
- Validasi: tanggal kembali sama dengan atau lebih awal dari tanggal sewa harus ditolak.
- Pengembalian pada transaksi yang sama dua kali harus ditolak.
- Ubah tarif denda di halaman Pengembalian, lalu pastikan transaksi berikutnya memakai tarif baru.
