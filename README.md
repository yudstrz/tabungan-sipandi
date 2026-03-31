# Tabungan Sipandi - Sistem Digitalisasi Tabungan

## Latar Belakang Proyek

Tabungan Sipandi pada mulanya berjalan dengan sistem pendataan dan registrasi yang masih sepenuhnya **manual** dan **tidak terkoneksi satu sama lain**. Data pendaftar, formulir fisik, serta bukti identitas anggota terpencar dan sulit untuk dikelola. Tidak adanya sinkronisasi ini sering kali menyebabkan lamanya pelayanan, redudansi pencatatan, dan risiko hilangnya dokumen.

Demi mengatasi permasalahan tersebut, aplikasi **Tabungan Sipandi** ini dibuat untuk mewujudkan **digitalisasi** dan menciptakan konektivitas antar data. Dengan sistem _online_ terpusat, seluruh alur pendaftaran dari mulai pengisian NIK hingga penyimpanan bukti registrasi kini langsung terekam dan saling terintegrasi ke dalam satu entri basis data.

## Hasil Proyek & Fitur Utama

Berdasarkan arsitektur yang telah dibangun, proyek ini mencakup solusi-solusi berikut:

1. **Digitalisasi Pendaftaran (*Paperless*)**
   Sistem telah memodernisasi bentuk pendaftaran kertas menjadi form digital. Sistem meminta input kunci:
   - `Nama Lengkap`
   - `NIK (Nomor Induk Kependudukan)`: Kapasitas NIK telah dikonfigurasi menggunakan string 16-digit di database agar tidak terjadi *integer overflow* maupun identitas tak valid.
   - `Email & Alamat Lengkap`
   
2. **Penyimpanan Bukti Terintegrasi (BLOB/Binary)**
   Dokumen persyaratan fisik atau bukti pendaftaran digantikan dengan teknologi unggah file (*File Upload*). File digital ini secara aman dienkapsulasi dan disimpan langsung ke dalam database (*binary content*), mencegah bukti tercecer seperti pada sistem manual lama.

3. **Manajemen Nasabah & Tabel Responsif (Mobile-Ready)**
   Sistem kini dilengkapi dengan dashboard daftar anggota yang memiliki fitur:
   - **Tabel Antarmuka Modern**: Navigasi tabel di desktop yang bersih dengan fitur pencarian langsung (*Live Search*).
   - **Card-Transformation (Mobile)**: Pada layar HP, tabel otomatis berubah menjadi kartu (*Cards*) info yang elegan agar mudah dibaca.
   - **Modal View & CRUD**: Fitur pop-up untuk melihat foto bukti identitas tanpa pindah halaman, serta kemampuan untuk memperbarui (Edit) dan menghapus data nasabah secara instan.

4. **UI/UX Modern, Elegan & Kompatibel untuk Mobile**
   Sisi UI/UX telah dirombak mutlak untuk menjamin estetika kelas perbankan modern:
   - **Responsif**: Struktur form dan tabel sangat fleksibel dan nyaman diakses dari _smartphone_ maupun _desktop_.
   - **Skema Warna Konsisten**: Mempertahankan _brand identity_ warna **Biru Sipandi (#007bff)** dengan latar abu cerah (**#f8f9fa**), ditambah dengan desain *Shadow Depth* ala aplikasi *fintech* populer.
   - **Interaktif UX**: Mengusung area interaktif *Drag and Drop* untuk pengunggahan bukti dengan transisi *hover* yang sangat halus (*fluid/micro-interactions*).

4. **Mesin Backend Berbasis Laravel**
   Memanfaatkan kestabilan dari framework MVC (Laravel) yang memvalidasi *request*. Sistem MVC memastikan *Controller* (`RegisterController`) menjaga agar email yang didaftarkan terjamin unik (*Unique*), dan memastikan format data valid sebelum direkam ke database.

## Cara Menjalankan

1. Instalasi dependensi PHP:
   ```bash
   composer install
   ```
2. Pastikan file `.env` telah dikonfigurasi dengan profil Database Anda (MySQL/PostgreSQL/sqlite dsb).
3. Jalankan rute database agar struktur penyimpanan digital terbentuk:
   ```bash
   php artisan migrate
   ```
4. Hidupkan server:
   ```bash
   php artisan serve
   ```
5. Akses *portal* pendaftarannya di `http://127.0.0.1:8000/register`.
6. Akses *daftar anggota* di `http://127.0.0.1:8000/members`.

---
*Proyek ini diciptakan sebagai transisi nyata Tabungan Sipandi dari sistem tertinggal menjadi ekosistem digital yang bersih, terhubung, dan efisien.*
