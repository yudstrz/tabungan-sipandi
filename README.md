# Sipandi - Sistem Integrasi Pengelolaan Dana Anak Binaan

![Sipandi Banner](https://via.placeholder.com/1200x400/0d6efd/ffffff?text=Tabungan+Sipandi+-+LPKA+Kelas+II+Bandung)

Sipandi adalah aplikasi **Sistem Tabungan & Point-of-Sales (POS) Koperasi** berbasis web yang dirancang khusus untuk mengelola sirkulasi dana, tabungan, dan pembelanjaan Anak Binaan di **Lembaga Pembinaan Khusus Anak (LPKA / Lapas Anak)** secara tersentralisasi dan transparan.

Aplikasi ini tidak sekadar mencatat saldo, melainkan menghubungkan pencatatan keuangan antara **Orang Tua / Wali**, staf operasional (**Kasir Koperasi**), dan **Admin LPKA**.

---

## 🌟 Fitur Unggulan

Sistem ini menggunakan arsitektur *Role-Based Access Control* (Multi-Peran) dengan 3 panel ekosistem utama:

### 1. Panel Otoritas Admin (Executive Dashboard)

- **Top-Level Monitoring**: Memantau perputaran **Total Rekening Bank Bersama** (dana fisik gabungan milik seluruh anak binaan) secara *real-time*.
- **Validasi Satu Pintu**: Semua uang kiriman dari wali (via transfer Bank BRI resmi) wajib melalui persetujuan (Acc) Admin agar saldo anak sah bertambah.
- **Log Histori**: Akses *read-only* seluruh transaksi uang masuk (Top-Up) dan uang keluar (Belanja).

### 2. Mesin Kasir & Koperasi (Smart POS)

- **Shopping Cart Integrations**: Kasir dapat melayani jajanan/belanja anak di lapangan melalui antarmuka *Point-of-Sales* berbasis web.
- **Auto-Deduct Saldo**: Saat Checkout, saldo anak otomatis terpotong dari *database* (tanpa butuh Acc Admin), dan stok barang otomatis berkurang.
- **Inventaris Barang (CRUD)**: Kasir dapat menambah daftar barang dagangan beserta gambar, harga, dan manajemen batas stok.
- **Setoran Tunai**: Modul penerimaan uang fisik dari wali yang datang langsung ke LPKA.

### 3. Portal Dashboard Wali

- **Self-Service NIK Linking**: Pendaftaran akun aman. Wali hanya bisa mendaftar dan menghubungkan akun mereka menggunakan 16 digit NIK Anak Binaan yang telah terdaftar di server LPKA.
- **Multiple Children Tracking**: Jika satu wali memiliki lebih dari 1 anak binaan, sistem menyediakan opsi pindah anak secara mulus (*seamless switch*).
- **Detil Laporan Pengeluaran**: Layaknya M-Banking, wali bisa melihat **Struk Digital** harian (Misal: *Rabu - Belanja 1x Susu Kotak, 2x Pensil*).
- **Gerbang Top-Up Resmi**: Permintaan instruksi setoran yang diawasi keamanan tinggi.

---

## 🛠 Teknologi yang Digunakan

- **Backend**: Laravel 11 (PHP 8.2+)
- **Database**: SQLite (Development) / MySQL/PostgreSQL (Production)
- **Frontend**: HTML5, Blade Templating, Vanilla CSS3 (Custom SaaS-Grade Styling)
- **Logika Cart POS**: Vanilla JavaScript (`cart-state`, `event listeners`)

---

## 🚀 Instalasi & Cara Menjalankan (Local)

1. **Clone Repositori Lengkap**

   ```bash
   git clone https://github.com/yudstrz/tabungan-sipandi.git
   cd tabungan-sipandi
   ```

2. **Instal Dependensi**

   ```bash
   composer install
   ```

3. **Duplikasi Konfigurasi Lingkungan (ENV)**

   ```bash
   cp .env.example .env
   ```

4. **Siapkan Kunci Aplikasi & Database**

   ```bash
   php artisan key:generate
   ```

   *(Secara bawaan menggunakan DB_CONNECTION=sqlite. Jika Anda menggunakan MySQL, ubah di `.env` terlebih dahulu)*
5. **Lakukan Migrasi & Inject Data Awal (Dummy Data)**

   ```bash
   php artisan migrate:fresh --seed
   ```

   > Perintah ini sangat penting karena akan membuat akun **Admin**, **Kasir**, dan beberapa **Anak Binaan + Barang Dagangan Kantin** awal.
   >
6. **Jalankan Peladen Lokal**

   ```bash
   php artisan serve
   ```

   **Buka di Browser**: `http://127.0.0.1:8000`

---

## 🔑 Hak Akses Pengujian (*Test Credentials*)

Setelah perintah *seed* berhasil, Anda dapat mengakses 3 portal tersebut menggunakan data:

| Peran | Login Tautan | Alamat Email | Password |
| :------------------ | :----------------------------------------------------------- | :-------------------- | :-------------- |
| **Admin** | `/login` | `admin@sipandi.com` | `password123` |
| **Kasir** | `/login` | `kasir@sipandi.com` | `password123` |
| **Orang Tua** | `/login` *(atau Register via NIK: `3210000000000001`)* | `ortu@sipandi.com` | `password123` |

---

*Dikembangkan untuk pengelolaan tabungan dan koperasi Anak Binaan di Lembaga Pembinaan Khusus Anak (LPKA / Lapas Anak).*
