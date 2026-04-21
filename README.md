# Next-Pos
Next Pos adalah aplikasi web Point of Sales (Kasir) modern yang dibangun menggunakan framework Laravel dan Tailwind CSS. Aplikasi ini dirancang untuk memudahkan UMKM dalam mengelola transaksi harian, inventaris barang, hingga mencetak struk secara real-time.

# 🛒 Next POS - Laravel Cashier Application

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

Sultan POS adalah aplikasi web *Point of Sales* (Kasir) modern yang dibangun menggunakan framework Laravel dan Tailwind CSS. Aplikasi ini dirancang untuk memudahkan UMKM dalam mengelola transaksi harian, inventaris barang, hingga mencetak struk secara *real-time*.

## ✨ Fitur Unggulan

- **📷 Barcode Scanner Integration:** Mendukung *scan* *barcode* menggunakan kamera HP atau *webcam* laptop secara langsung (HTML5-QRCode).
- **👥 Role-Based Access Control (RBAC):** Pemisahan hak akses antara **Admin** (kendali penuh) dan **Kasir** (hanya transaksi).
- **📦 Manajemen Stok:** Pencatatan dan pengurangan stok barang secara otomatis saat transaksi berhasil.
- **🛒 Keranjang Belanja Dinamis:** Sistem keranjang transaksi responsif menggunakan JavaScript Fetch API tanpa perlu *reload* halaman.
- **🖨️ Cetak Struk / Nota:** Format struk yang dioptimalkan untuk dicetak menggunakan printer thermal Bluetooth/USB.
- **📊 Dashboard & Laporan Keuangan:** Ringkasan omzet harian, bulanan, dan total transaksi yang mudah dibaca.
- **🗑️ Sistem Void Transaksi:** Admin dapat membatalkan transaksi dan stok akan dikembalikan secara otomatis.

## 🛠️ Tech Stack

- **Backend:** Laravel (PHP)
- **Frontend:** Blade Templating, Tailwind CSS, Alpine.js
- **Database:** MySQL
- **Libraries:** SweetAlert2 (Pop-up), HTML5-QRCode (Scanner)

## 🚀 Cara Instalasi (Local Development)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di komputer/laptop Anda:

1. **Clone Repository**
   ```bash
   git clone [https://github.com/USERNAME_GITHUB_LO/sultan-pos.git](https://github.com/USERNAME_GITHUB_LO/sultan-pos.git)
   cd sultan-pos
