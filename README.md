# Aplikasi Pemesanan Kurir Online

## Deskripsi Aplikasi
Aplikasi Pemesanan Kurir Online adalah sistem berbasis web yang memungkinkan pengguna untuk melakukan pemesanan layanan pengiriman barang dengan berbagai pilihan layanan. Aplikasi ini dikembangkan menggunakan PHP dan menyimpan data pemesanan dalam format JSON.

## Tujuan Aplikasi
1. Menyediakan platform pemesanan kurir yang mudah digunakan
2. Menghitung biaya pengiriman berdasarkan jarak dan jenis layanan
3. Menyimpan riwayat pemesanan kurir
4. Memudahkan pengelolaan data pemesanan kurir

## Cara Penggunaan
1. Pastikan XAMPP sudah terinstall dan service Apache berjalan
2. Letakkan folder aplikasi di direktori `htdocs`
3. Akses aplikasi melalui browser dengan URL `http://localhost/latihansoal`
4. Isi form pemesanan dengan data yang diperlukan:
   - Nama pengirim
   - Nomor HP
   - Pilih jenis layanan (Reguler/Express/Same Day)
   - Masukkan jarak pengiriman
5. Sistem akan menampilkan total biaya pengiriman
6. Data pemesanan akan tersimpan secara otomatis

## Struktur Folder
```
latihansoal/
├── bootstrap.css      # File CSS untuk styling
├── data.json         # File penyimpanan data pemesanan
├── index.php         # File utama aplikasi
└── README.md         # Dokumentasi aplikasi
```

## Fitur Aplikasi
1. Tiga jenis layanan pengiriman:
   - Reguler (Biaya dasar: Rp 5.000, Tarif per km: Rp 2.000)
   - Express (Biaya dasar: Rp 10.000, Tarif per km: Rp 3.000)
   - Same Day (Biaya dasar: Rp 20.000, Tarif per km: Rp 5.000)
2. Perhitungan otomatis total biaya pengiriman
3. Penyimpanan data pemesanan dalam format JSON
4. Interface yang responsif dengan Bootstrap
  