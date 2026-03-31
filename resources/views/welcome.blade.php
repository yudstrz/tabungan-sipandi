@extends('layouts.app')

@section('title', 'Sipandi - Digitalisasi Tabungan Anak Binaan Terintegrasi')

@push('styles')
<style>
    .hero-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 50px;
        margin-top: 40px;
    }
    .hero-content {
        flex: 1;
        max-width: 600px;
    }
    .hero-title {
        font-size: 48px;
        font-weight: 800;
        letter-spacing: -1.5px;
        margin-bottom: 20px;
        color: var(--dark);
    }
    .hero-title span {
        color: var(--primary);
    }
    .hero-subtitle {
        font-size: 18px;
        color: var(--text-muted);
        margin-bottom: 40px;
        line-height: 1.6;
    }
    .hero-actions {
        display: flex;
        gap: 15px;
    }
    .hero-btn {
        padding: 16px 32px;
        font-size: 16px;
    }
    .hero-image {
        flex: 1;
        display: flex;
        justify-content: center;
        position: relative;
    }
    .hero-image svg {
        width: 100%;
        max-width: 500px;
        filter: drop-shadow(0 20px 30px rgba(0,123,255,0.15));
    }

    /* Portal Access Cards */
    .features-section {
        margin-top: 100px;
        margin-bottom: 50px;
    }
    .section-heading {
        text-align: center;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 50px;
    }
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }
    .feature-card {
        padding: 30px;
        border-radius: var(--radius-2xl);
        background: white;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border);
        transition: transform 0.3s, box-shadow 0.3s;
        text-align: center;
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-float);
    }
    .feature-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    .feature-icon svg {
        width: 32px;
        height: 32px;
        fill: var(--primary);
    }
    .feature-card h3 {
        font-size: 20px;
        margin-bottom: 12px;
    }
    .feature-card p {
        font-size: 14px;
        color: var(--text-muted);
    }

    @media (max-width: 900px) {
        .hero-section { flex-direction: column; text-align: center; }
        .hero-actions { justify-content: center; }
    }
</style>
@endpush

@section('content')
    <div class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Ekosistem Keuangan <span>Anak Binaan</span> Terpadu</h1>
            <p class="hero-subtitle">
                Platform digital untuk memudahkan Orang Tua mengirimkan uang saku secara transparan, aman, dan langsung terpantau oleh Admin Pusat & sistem Kasir Pos di lapangan.
            </p>
            <div class="hero-actions">
                @guest
                    <a href="{{ route('register') }}" class="btn-primary hero-btn">Daftar Sebagai Wali</a>
                    <a href="{{ route('login') }}" class="btn-primary-outline hero-btn">Masuk Portal</a>
                @else
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.portal') }}" class="btn-primary hero-btn">Buka Panel Admin</a>
                    @elseif(Auth::user()->role === 'kasir')
                        <a href="{{ route('cashier.portal') }}" class="btn-primary hero-btn">Buka Kasir POS</a>
                    @else
                        <a href="{{ route('parent.portal') }}" class="btn-primary hero-btn">Buka Portal Wali</a>
                    @endif
                @endguest
            </div>
        </div>
        <div class="hero-image">
            <svg viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="primary-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#0056b3" />
                        <stop offset="100%" stop-color="#007bff" />
                    </linearGradient>
                </defs>
                <circle cx="250" cy="250" r="250" fill="var(--primary-light)"/>
                <!-- Decorative Abstract Dashboard Illustration -->
                <rect x="100" y="150" width="300" height="200" rx="20" fill="white" />
                <rect x="100" y="150" width="300" height="40" rx="20" fill="var(--light)" />
                <circle cx="120" cy="170" r="6" fill="#ff5f56" />
                <circle cx="140" cy="170" r="6" fill="#ffbd2e" />
                <circle cx="160" cy="170" r="6" fill="#27c93f" />
                <rect x="130" y="210" width="100" height="15" rx="7.5" fill="var(--border)" />
                <rect x="130" y="240" width="240" height="10" rx="5" fill="#f1f5f9" />
                <rect x="130" y="260" width="180" height="10" rx="5" fill="#f1f5f9" />
                <rect x="130" y="280" width="200" height="10" rx="5" fill="#f1f5f9" />
                
                <!-- Floating Graph Element -->
                <rect x="250" y="100" width="180" height="120" rx="15" fill="url(#primary-gradient)" />
                <path d="M 270 190 Q 290 150 310 170 T 350 140 T 400 130" fill="none" stroke="white" stroke-width="4" stroke-linecap="round"/>
                <circle cx="270" cy="190" r="5" fill="white" />
                <circle cx="310" cy="170" r="5" fill="white" />
                <circle cx="350" cy="140" r="5" fill="white" />
                <circle cx="400" cy="130" r="5" fill="white" />
            </svg>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section">
        <h2 class="section-heading">Arsitektur Multi-Peran</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
                <h3>Orang Tua / Wali</h3>
                <p>Transfer saku anak dengan cepat. Kirim via Bank atau titipkan uang tunai yang tercatat langsung di sistem riwayat.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4V8h16v10zM12 10H6v2h6v-2zm0 3H6v2h6v-2zm8-6H4V6h16v1z"/></svg>
                </div>
                <h3>Sistem Kasir POS</h3>
                <p>Pengecekan sisa saldo harian anak dalam satu detik dan penerimaan uang cash on-the-spot di lapangan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 6h2v2h-2V7zm0 4h2v8h-2v-8z"/></svg>
                </div>
                <h3>Otoritas Admin</h3>
                <p>Validasi dan Acc setiap transaksi masuk secara terpusat. Jamin keamanan uang anak tanpa ada selisih.</p>
            </div>
        </div>
    </div>
@endsection
