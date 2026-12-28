@extends('layouts.app')

@section('title', 'Demo Aplikasi - Tabungan SIPANDI')

@push('styles')
<style>
    .demo-header {
        max-width: 720px;
        margin: 12px 0 32px;
    }
    .demo-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--primary);
        margin-bottom: 10px;
    }
    .demo-header h1 { font-size: 32px; margin-bottom: 10px; }
    .demo-header p { color: var(--text-muted); font-size: 15px; }

    .demo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }
    .demo-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 24px;
        border: 1px solid var(--border);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .role-tag {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 6px;
        margin-bottom: 12px;
    }
    .tag-admin { background: var(--primary-light); color: var(--primary-hover); }
    .tag-kasir { background: #ecfdf5; color: var(--success); }
    .tag-ortu { background: #fffbeb; color: var(--warning); }

    .demo-card h3 { font-size: 18px; margin-bottom: 8px; }
    .demo-card p { font-size: 14px; color: var(--text-muted); margin-bottom: 16px; }

    .cred-box {
        background: var(--light);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 10px 12px;
        font-size: 13px;
        margin-bottom: 16px;
    }
    .cred-box div { display: flex; justify-content: space-between; gap: 10px; padding: 2px 0; }
    .cred-box code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-weight: 700;
        color: var(--dark);
    }

    .btn-demo {
        width: 100%;
        padding: 11px 16px;
        border: none;
        border-radius: var(--radius-md);
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        background: var(--primary);
        color: white;
    }
    .btn-demo:hover { background: var(--primary-hover); }

    .extra-info {
        background: white;
        border-radius: var(--radius-xl);
        padding: 22px 24px;
        border: 1px solid var(--border);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
    .extra-info h4 { font-size: 16px; margin-bottom: 4px; }
    .extra-info p { font-size: 14px; color: var(--text-muted); }
</style>
@endpush

@section('content')
    <div class="demo-header">
        <div class="demo-badge">Bagian 2 / Demo Aplikasi Laravel</div>
        <h1>Akses Demo SIPANDI</h1>
        <p>
            Pilih salah satu peran di bawah ini untuk langsung masuk ke portal demo dengan satu klik, atau masuk manual di halaman <a href="{{ route('login') }}">Login</a>.
        </p>
    </div>

    <div class="demo-grid">
        <div class="demo-card">
            <div>
                <span class="role-tag tag-admin">Peran 1 - Admin</span>
                <h3>Panel Admin LPKA</h3>
                <p>Lihat total dana rekening bersama, setujui atau tolak top-up wali, dan periksa riwayat transaksi.</p>
                <div class="cred-box">
                    <div><span>Email:</span> <code>admin@sipandi.com</code></div>
                    <div><span>Password:</span> <code>password123</code></div>
                </div>
            </div>
            <form action="{{ route('demo.login', 'admin') }}" method="POST">
                @csrf
                <button type="submit" class="btn-demo">Masuk sebagai Admin</button>
            </form>
        </div>

        <div class="demo-card">
            <div>
                <span class="role-tag tag-kasir">Peran 2 - Kasir</span>
                <h3>Kasir Koperasi (POS)</h3>
                <p>Proses belanja anak binaan, potong saldo dan stok barang otomatis, kelola barang, dan catat setoran tunai.</p>
                <div class="cred-box">
                    <div><span>Email:</span> <code>kasir@sipandi.com</code></div>
                    <div><span>Password:</span> <code>password123</code></div>
                </div>
            </div>
            <form action="{{ route('demo.login', 'kasir') }}" method="POST">
                @csrf
                <button type="submit" class="btn-demo">Masuk sebagai Kasir</button>
            </form>
        </div>

        <div class="demo-card">
            <div>
                <span class="role-tag tag-ortu">Peran 3 - Wali</span>
                <h3>Portal Orang Tua / Wali</h3>
                <p>Pantau saldo anak binaan, lihat rincian belanja kantin, kirim bukti top-up, atau tautkan anak lain via NIK.</p>
                <div class="cred-box">
                    <div><span>Email:</span> <code>ortu@sipandi.com</code></div>
                    <div><span>Password:</span> <code>password123</code></div>
                </div>
            </div>
            <form action="{{ route('demo.login', 'ortu') }}" method="POST">
                @csrf
                <button type="submit" class="btn-demo">Masuk sebagai Wali</button>
            </form>
        </div>
    </div>

    <div class="extra-info">
        <div>
            <h4>Uji Coba Pendaftaran Wali Baru (Tautkan NIK)</h4>
            <p>
                Gunakan NIK Anak Binaan demo: <code>3210000000000001</code>, <code>3210000000000002</code>, atau <code>3210000000000003</code> di halaman Register.
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('register') }}" class="btn-primary-outline" style="padding: 10px 16px; border-radius: 8px; font-weight: 600;">Coba Register Wali</a>
            <a href="{{ url('/') }}" class="btn-primary-outline" style="padding: 10px 16px; border-radius: 8px; font-weight: 600;">Kembali ke Penjelasan</a>
        </div>
    </div>
@endsection
