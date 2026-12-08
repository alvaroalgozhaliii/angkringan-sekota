# Test Case Inti: Angkringan Sekota

Daftar test case ringkas yang berfokus pada alur inti dan fungsi utama sistem.

## 1. Website Publik & Pemesanan (`/`)

| ID | Fitur | Langkah Uji | Hasil yang Diharapkan |
| :--- | :--- | :--- | :--- |
| `TC-01` | Profil, Menu & Filter | Buka `/`, pindah tab (`Beranda`, `Menu`, `Tentang Kami`, `Lokasi & Kontak`), filter kategori (`Makanan`, `Minuman`, `Camilan`), dan cari menu. | Halaman tampil normal, produk `tayang` sesuai kategori/kata kunci, dan produk `stok = 0` bertanda `Habis` tidak bisa dipesan. |
| `TC-02` | Pesan Online (Tunai) | Pilih menu ke keranjang, buka modal pesanan, isi Nama, WA, pilih `Makan di Tempat`/`Bawa Pulang`, pilih `Tunai`, klik `Simpan ke Kasir`. | Nomor transaksi `TRX-YYYYMMDD-XXX` muncul, status `menunggu_pembayaran`, stok belum berkurang sebelum dibayar. |
| `TC-03` | Pesan Online (QRIS) | Pilih menu, isi Nama & WA, pilih `QRIS`, unggah foto bukti bayar (JPG/PNG/WebP <= 2 MB), klik `Simpan ke Kasir`. | Transaksi tersimpan dengan status `menunggu_verifikasi`, foto bukti tersimpan, dan batas bayar aktif. |
| `TC-04` | Pesan Online (Dikirim) | Pilih tipe `Dikirim`, isi alamat pengiriman, lalu kirim pesanan. | Alamat wajib diisi; total harga otomatis ditambah `tarif_pengiriman`. |
| `TC-05` | Cek Status & Nota 58mm | Buka `/cek-pesanan?nomor=<kode>`, unggah ulang bukti QRIS (jika menunggu bayar & belum kedaluwarsa), lalu buka `Lihat nota 58mm`. | Status, stepper tahapan, riwayat notifikasi, dan rincian nota 58mm (`/nota-pesanan`) tampil sesuai data transaksi. |
| `TC-06` | Ulasan Pengunjung | Di tab `Lokasi & Kontak`, isi nama, pilih rating 1-5 bintang, tulis ulasan, lalu kirim. | Ulasan tersimpan (`POST /kirim-ulasan`) dan langsung muncul pada daftar ulasan. |

---

## 2. Autentikasi & Hak Akses (`/admin/login`)

| ID | Fitur | Langkah Uji | Hasil yang Diharapkan |
| :--- | :--- | :--- | :--- |
| `TC-07` | Login & Redirect Role | Login di `/admin/login` sebagai `super_admin` dan sebagai `pegawai`; uji juga password salah. | `super_admin` masuk ke `/admin/dashboard`, `pegawai` masuk ke `/pegawai/dashboard`; password salah ditolak dengan pesan error. |
| `TC-08` | Pembatasan Akses & Logout | Saat login `pegawai`, akses `/admin/dashboard` atau `/admin/pengguna`; lalu klik `Keluar`. | `pegawai` mendapat `403 Forbidden` pada rute khusus `super_admin`; logout mengakhiri sesi dan kembali ke `/admin/login`. |

---

## 3. Operasional Pegawai (`/pegawai/*`)

| ID | Fitur | Langkah Uji | Hasil yang Diharapkan |
| :--- | :--- | :--- | :--- |
| `TC-09` | Kasir Langsung (Tunai & QRIS) | Di `/pegawai/kasir`, pilih menu, isi Nama & WA, uji pembayaran `Tunai` (hitung kembalian) dan `QRIS` (nominal otomatis = total), lalu simpan. | Transaksi tercatat (`sumber = kasir`, `status = diproses`), kembalian akurat, dan stok menu langsung berkurang. |
| `TC-10` | Verifikasi QRIS & Konfirmasi Tunai | Di `/pegawai/pesanan/{id}`, lakukan `Validasi` bukti QRIS (atau `Tolak` dengan alasan >= 5 karakter), dan `Terima uang` untuk pesanan tunai. | Validasi QRIS / konfirmasi tunai mengubah status menjadi `diproses` dan mengurangi stok 1 kali; penolakan QRIS mengembalikan ke `menunggu_pembayaran`. |
| `TC-11` | Serahkan & Tolak Pesanan | Pada pesanan `diproses`, klik `Serahkan`; pada pesanan lain yang stoknya sudah terpotong, klik `Tolak` dengan alasan >= 5 karakter. | `Serahkan` mengubah status ke `selesai`; `Tolak` mengubah status ke `dibatalkan` dan mengembalikan stok produk. |
| `TC-12` | Kelola Produk & Stok | Di `/pegawai/produk`, tambah produk baru, ubah data/best seller, ubah stok langsung, dan hapus produk. | Data dan gambar produk tersimpan/diperbarui/terhapus sesuai aksi dan tercatat di log aktivitas. |
| `TC-13` | Tampilan Website & Banner | Di `/pegawai/konten`, ubah judul/warna tema/kontak, serta tambah, ubah status, dan hapus banner promo. | Perubahan langsung tampil di `/` dan banner aktif tampil sesuai urutan di carousel beranda. |

---

## 4. Super Admin (`/admin/*`)

| ID | Fitur | Langkah Uji | Hasil yang Diharapkan |
| :--- | :--- | :--- | :--- |
| `TC-14` | Dashboard & Pengaturan QRIS | Login `super_admin`, cek ringkasan omzet/antrean di `/admin/dashboard`, lalu ubah nama merchant, gambar QRIS, dan batas bayar (`PUT /admin/dashboard/qris`). | Ringkasan dan grafik 7 hari tampil akurat; pengaturan QRIS baru langsung aktif untuk pemesanan publik. |
| `TC-15` | Manajemen Pengguna & Profil Usaha | Di `/admin/pengguna`, tambah/ubah role/hapus akun (termasuk uji proteksi akun sendiri/super admin terakhir); di `/admin/profil`, ubah identitas usaha. | Akun valid tersimpan, proteksi Super Admin terakhir/akun sendiri mencegah penghapusan/penurunan role, dan profil usaha tersimpan. |
| `TC-16` | Pantau Pesanan, Pelanggan, Ulasan & Log | Cek koreksi/batal pesanan (`/admin/pesanan`), riwayat pelanggan (`/admin/pelanggan`), toggle/hapus ulasan (`/admin/ulasan`), dan filter log (`/admin/log`). | Koreksi item menghitung ulang total & kembalian, riwayat pelanggan tampil, toggle ulasan mengatur tampil/tidaknya di publik, dan log aktivitas tersaring sesuai filter. |
