@extends('layouts.app')

@section('title', 'Sipandi - Sistem Tabungan Anak Binaan LPKA II Bandung')

@push('styles')
<style>
    .hero {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 40px;
        align-items: start;
        padding: 24px 0 48px;
        border-bottom: 1px solid var(--border);
    }
    .eyebrow {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--primary);
        margin-bottom: 12px;
    }
    .hero h1 {
        font-size: 40px;
        font-weight: 800;
        letter-spacing: -1px;
        line-height: 1.15;
        color: var(--dark);
        margin-bottom: 16px;
    }
    .hero p {
        font-size: 16px;
        color: var(--text-muted);
        line-height: 1.65;
        margin-bottom: 24px;
        max-width: 580px;
    }
    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .btn-solid {
        background: var(--primary);
        color: white !important;
        padding: 12px 22px;
        border-radius: var(--radius-md);
        font-weight: 700;
        font-size: 14px;
    }
    .btn-solid:hover { background: var(--primary-hover); }
    .btn-outline {
        background: white;
        color: var(--dark) !important;
        border: 1px solid var(--border);
        padding: 12px 22px;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 14px;
    }
    .btn-outline:hover { background: var(--light); }

    .fact-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 24px;
    }
    .fact-panel h2 {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 14px;
        color: var(--dark);
    }
    .fact-list {
        display: grid;
        gap: 12px;
    }
    .fact-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
    }
    .fact-row:last-child { border-bottom: none; padding-bottom: 0; }
    .fact-row span { color: var(--text-muted); }
    .fact-row strong { color: var(--dark); text-align: right; }

    .section-block {
        padding: 48px 0;
        border-bottom: 1px solid var(--border);
    }
    .section-head {
        margin-bottom: 24px;
        max-width: 680px;
    }
    .section-head h2 { font-size: 26px; margin-bottom: 8px; }
    .section-head p { font-size: 15px; color: var(--text-muted); }

    .compare-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
    .compare-box {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 24px;
    }
    .compare-box.is-problem { border-top: 3px solid var(--danger); }
    .compare-box.is-solution { border-top: 3px solid var(--success); }
    .compare-box h3 { font-size: 17px; margin-bottom: 14px; }
    .compare-box ul { display: grid; gap: 10px; }
    .compare-box li {
        font-size: 14px;
        color: var(--text-main);
        padding-left: 16px;
        position: relative;
    }
    .compare-box li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 9px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--text-muted);
    }
    .compare-box.is-problem li::before { background: var(--danger); }
    .compare-box.is-solution li::before { background: var(--success); }

    .flow-list {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
    }
    .flow-item {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 18px 16px;
    }
    .flow-step-num {
        font-size: 12px;
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 6px;
    }
    .flow-item h4 { font-size: 15px; margin-bottom: 6px; }
    .flow-item p { font-size: 13px; color: var(--text-muted); line-height: 1.5; }

    .role-table {
        width: 100%;
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        overflow: hidden;
        border-collapse: collapse;
    }
    .role-table th, .role-table td {
        padding: 16px 20px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
    }
    .role-table th {
        background: var(--light);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
    }
    .role-table tr:last-child td { border-bottom: none; }

    .demo-cta {
        margin-top: 48px;
        background: var(--dark);
        color: white;
        border-radius: var(--radius-xl);
        padding: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }
    .demo-cta h2 { color: white; font-size: 22px; margin-bottom: 6px; }
    .demo-cta p { color: #cbd5e1; font-size: 14px; max-width: 580px; }
    .btn-cta-light {
        background: white;
        color: var(--dark) !important;
        padding: 12px 22px;
        border-radius: var(--radius-md);
        font-weight: 700;
        font-size: 14px;
        white-space: nowrap;
    }
    .btn-cta-light:hover { background: #e2e8f0; }

    @media (max-width: 900px) {
        .hero, .compare-grid, .flow-list { grid-template-columns: 1fr; }
        .hero h1 { font-size: 32px; }
        .demo-cta { flex-direction: column; align-items: flex-start; }
    }
</style>
@endpush

@section('content')
    <section class="hero">
        <div>
            <span class="eyebrow">Bagian 1 / Studi Kasus LPKA Kelas II Bandung</span>
            <h1>Tabungan SIPANDI untuk Pengelolaan Dana Anak Binaan</h1>
            <p>
                Aplikasi web untuk mencatat tabungan, kiriman uang saku dari orang tua/wali, dan transaksi belanja koperasi anak binaan di LPKA Kelas II Bandung secara tercatat dan mudah diaudit.
            </p>
            <div class="hero-actions">
                <a href="{{ route('demo.index') }}" class="btn-solid">Buka Demo Aplikasi</a>
                <a href="#alur-sistem" class="btn-outline">Lihat Alur Sistem</a>
            </div>
        </div>

        <aside class="fact-panel">
            <h2>Ringkasan Sistem</h2>
            <div class="fact-list">
                <div class="fact-row">
                    <span>Instansi</span>
                    <strong>LPKA Kelas II Bandung</strong>
                </div>
                <div class="fact-row">
                    <span>Alamat</span>
                    <strong>Jl. Pacuan Kuda No. 3, Sukamiskin</strong>
                </div>
                <div class="fact-row">
                    <span>Peran Pengguna</span>
                    <strong>Admin, Kasir Koperasi, Orang Tua/Wali</strong>
                </div>
                <div class="fact-row">
                    <span>Basis Data</span>
                    <strong>Turso (libSQL) + Laravel 11</strong>
                </div>
            </div>
        </aside>
    </section>

    <section class="section-block">
        <div class="section-head">
            <h2>Latar Belakang Masalah dan Solusi</h2>
            <p>Pencatatan manual di lapangan menimbulkan selisih dan keterlambatan informasi. Sistem ini menggantinya dengan alur digital yang jelas.</p>
        </div>

        <div class="compare-grid">
            <div class="compare-box is-problem">
                <h3>Masalah Sebelumnya (Manual)</h3>
                <ul>
                    <li>Validasi kiriman uang dari orang tua lambat karena pengecekan bukti masih manual.</li>
                    <li>Pencatatan saldo dan pengeluaran harian rentan salah hitung.</li>
                    <li>Pembelian di koperasi belum langsung mengurangi saldo anak dan stok barang.</li>
                    <li>Orang tua tidak bisa mengecek sisa saldo dan rincian belanja anak secara langsung.</li>
                </ul>
            </div>

            <div class="compare-box is-solution">
                <h3>Solusi di Tabungan SIPANDI</h3>
                <ul>
                    <li>Admin menyetujui atau menolak transaksi top-up dalam satu antrean terpusat.</li>
                    <li>Kasir memproses belanja koperasi lewat POS; saldo anak dan stok barang terpotong otomatis.</li>
                    <li>Wali menautkan akun memakai 16 digit NIK anak untuk memantau saldo kapan saja.</li>
                    <li>Seluruh transaksi masuk dan belanja tercatat dengan waktu dan bukti yang jelas.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section-block" id="alur-sistem">
        <div class="section-head">
            <h2>Alur Kerja Sistem</h2>
            <p>Lima tahap dari pendaftaran wali hingga pencatatan belanja harian di koperasi.</p>
        </div>

        <div class="flow-list">
            <div class="flow-item">
                <div class="flow-step-num">Langkah 01</div>
                <h4>Tautkan NIK</h4>
                <p>Orang tua mendaftar atau masuk, lalu menautkan akun ke 16 digit NIK anak binaan.</p>
            </div>
            <div class="flow-item">
                <div class="flow-step-num">Langkah 02</div>
                <h4>Kirim Dana</h4>
                <p>Wali mengirim bukti transfer bank melalui portal wali atau menyetor tunai ke kasir.</p>
            </div>
            <div class="flow-item">
                <div class="flow-step-num">Langkah 03</div>
                <h4>Validasi Admin</h4>
                <p>Admin memeriksa bukti setoran dan menyetujui transaksi agar saldo anak bertambah.</p>
            </div>
            <div class="flow-item">
                <div class="flow-step-num">Langkah 04</div>
                <h4>Belanja POS</h4>
                <p>Kasir memilih anak dan barang belanja; saldo anak dan stok barang berkurang otomatis.</p>
            </div>
            <div class="flow-item">
                <div class="flow-step-num">Langkah 05</div>
                <h4>Pantau Riwayat</h4>
                <p>Wali melihat sisa saldo terbaru dan rincian item belanja harian dari portal wali.</p>
            </div>
        </div>
    </section>

    <section class="section-block" style="border-bottom: none; padding-bottom: 0;">
        <div class="section-head">
            <h2>Pembagian Hak Akses</h2>
            <p>Setiap peran hanya mengakses menu yang sesuai dengan tugasnya.</p>
        </div>

        <table class="role-table">
            <thead>
                <tr>
                    <th>Peran</th>
                    <th>Tugas Utama</th>
                    <th>Akses Portal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Admin</strong></td>
                    <td>Memantau total dana gabungan seluruh anak binaan dan menyetujui/menolak setoran masuk.</td>
                    <td>Panel Admin (<code>/admin</code>)</td>
                </tr>
                <tr>
                    <td><strong>Kasir Koperasi</strong></td>
                    <td>Melayani transaksi belanja anak di kantin (POS), mengelola stok barang, dan mencatat setoran tunai.</td>
                    <td>Kasir POS (<code>/cashier</code>)</td>
                </tr>
                <tr>
                    <td><strong>Orang Tua / Wali</strong></td>
                    <td>Mengirim bukti top-up, beralih antar anak binaan (jika lebih dari satu), dan melihat riwayat belanja.</td>
                    <td>Portal Wali (<code>/parent</code>)</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="demo-cta">
        <div>
            <h2>Bagian 2: Uji Coba Aplikasi (Demo)</h2>
            <p>Masuk ke halaman demo untuk mencoba seluruh portal (Admin, Kasir, dan Orang Tua) menggunakan akun demo yang sudah disiapkan.</p>
        </div>
        <a href="{{ route('demo.index') }}" class="btn-cta-light">Buka Halaman Demo</a>
    </section>
@endsection
