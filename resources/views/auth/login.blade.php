@extends('layouts.app')

@section('title', 'Login - Tabungan Sipandi')

@push('styles')
<style>
    .auth-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 200px);
    }
    .auth-card {
        background: white;
        padding: 40px;
        border-radius: var(--radius-2xl);
        box-shadow: var(--shadow-lg);
        width: 100%;
        max-width: 420px;
        border: 1px solid rgba(0,0,0,0.02);
    }
    .auth-header { text-align: center; margin-bottom: 30px; }
    .auth-header h1 { font-size: 26px; font-weight: 800; color: var(--dark); letter-spacing: -0.5px; margin-bottom: 8px; }
    .auth-header p { color: var(--text-muted); font-size: 14px; }
    .auth-footer { text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-muted); }
    .auth-footer a { color: var(--primary); font-weight: 600; }
    
    .btn-block { width: 100%; padding: 14px; margin-top: 10px; font-size: 15px; }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom: 15px;">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21ZM12 23C18.0751 23 23 18.0751 23 12C23 5.92487 18.0751 1 12 1C5.92487 1 1 5.92487 1 12C1 18.0751 5.92487 23 12 23Z" fill="var(--primary)"/>
                <path d="M12 16.5C14.4853 16.5 16.5 14.4853 16.5 12C16.5 9.51472 14.4853 7.5 12 7.5C9.51472 7.5 7.5 9.51472 7.5 12C7.5 14.4853 9.51472 16.5 12 16.5Z" fill="var(--primary)"/>
            </svg>
            <h1>Masuk ke Portal</h1>
            <p>Silakan masukkan kredensial Anda</p>
        </div>

        <form action="{{ route('login') }}" method="POST" autocomplete="off">
            @csrf
            <div style="margin-bottom: 20px;">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" class="form-input" placeholder="nama@email.com" required value="{{ old('email') }}" autocomplete="off">
            </div>
            <div style="margin-bottom: 20px;">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn-primary btn-block">Masuk Sekarang</button>
        </form>

        <div class="auth-footer">
            Belum punya akun Organisasi? <a href="{{ route('register') }}">Daftar Wali</a>
        </div>

        <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--border);">
            <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; color: var(--primary); margin-bottom: 10px; text-align: center;">
                Akses Demo Cepat (Password: password123)
            </div>
            <div style="display: grid; gap: 8px;">
                <form action="{{ route('demo.login', 'admin') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary-outline" style="width: 100%; padding: 9px 12px; font-size: 13px; border-radius: 8px; cursor: pointer;">
                        Demo Admin (admin@sipandi.com)
                    </button>
                </form>
                <form action="{{ route('demo.login', 'kasir') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary-outline" style="width: 100%; padding: 9px 12px; font-size: 13px; border-radius: 8px; cursor: pointer;">
                        Demo Kasir POS (kasir@sipandi.com)
                    </button>
                </form>
                <form action="{{ route('demo.login', 'ortu') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary-outline" style="width: 100%; padding: 9px 12px; font-size: 13px; border-radius: 8px; cursor: pointer;">
                        Demo Wali (ortu@sipandi.com)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
