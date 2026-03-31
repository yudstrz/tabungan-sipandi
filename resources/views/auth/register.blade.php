@extends('layouts.app')

@section('title', 'Pendaftaran Orang Tua - Tabungan Sipandi')

@push('styles')
<style>
    .register-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px 0;
    }
    .register-card {
        background: white;
        padding: 40px;
        border-radius: var(--radius-2xl);
        box-shadow: var(--shadow-lg);
        width: 100%;
        max-width: 700px;
        border: 1px solid rgba(0,0,0,0.02);
    }
    .auth-header { text-align: center; margin-bottom: 35px; }
    .auth-header h1 { font-size: 28px; font-weight: 800; color: var(--dark); letter-spacing: -0.5px; margin-bottom: 8px; }
    .auth-header p { color: var(--text-muted); font-size: 15px; }
    
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .full-width { grid-column: span 2; }
    
    .upload-area {
        border: 2px dashed #cbd5e1;
        border-radius: var(--radius-xl);
        padding: 30px;
        text-align: center;
        cursor: pointer;
        background: #f8fafc;
        transition: all 0.2s;
    }
    .upload-area:hover { border-color: var(--primary); background: #f0f7ff; }
    .upload-area img { width: 40px; height: 40px; opacity: 0.6; margin-bottom: 12px; }
    .upload-area p { font-size: 14px; color: var(--text-main); font-weight: 500; margin: 0; }
    .upload-area span { display: block; font-size: 12px; color: var(--text-muted); margin-top: 5px; }
    input[type="file"] { display: none; }
    
    .error-msg { color: var(--danger); font-size: 12px; margin-top: 5px; font-weight: 500; }
    .btn-block { width: 100%; padding: 15px; font-size: 16px; margin-top: 10px; }
    
    @media (max-width: 600px) {
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
    }
</style>
@endpush

@section('content')
<div class="register-wrapper">
    <div class="register-card">
        <div class="auth-header">
            <h1>Pendaftaran Orang Tua</h1>
            <p>Silakan isi data diri Anda untuk terhubung ke Anak Binaan.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            
            <div class="full-width" style="margin-bottom: 5px;">
                <label class="form-label">Nama Lengkap Sesuai KTP</label>
                <input type="text" name="nama" class="form-input" placeholder="Contoh: Budi Santoso" required value="{{ old('nama') }}">
                @error('nama') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 5px;">
                <label class="form-label">Nomor Induk Kependudukan (NIK)</label>
                <input type="text" name="nik" class="form-input" placeholder="16 digit sesuai KTP" maxlength="16" required value="{{ old('nik') }}">
                @error('nik') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 5px;">
                <label class="form-label">NIK Anak Binaan (Wajib)</label>
                <input type="text" name="nik_anak" class="form-input" placeholder="Masukkan NIK Anak Anda" maxlength="16" required value="{{ old('nik_anak') }}">
                @error('nik_anak') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="full-width" style="margin-bottom: 5px;">
                <label class="form-label">Alamat Email Aktif</label>
                <input type="email" name="email" class="form-input" placeholder="nama@email.com" required value="{{ old('email') }}">
                @error('email') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="full-width" style="margin-bottom: 5px;">
                <label class="form-label">Alamat Rumah Lengkap</label>
                <textarea name="alamat" class="form-input" style="min-height: 80px; resize: vertical;" placeholder="Tuliskan alamat tinggal yang sesuai..." required>{{ old('alamat') }}</textarea>
                @error('alamat') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 5px;">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required>
                @error('password') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div style="margin-bottom: 5px;">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password di atas" required>
            </div>

            <div class="full-width" style="margin-bottom: 15px;">
                <label class="form-label">Bukti Pendaftaran / Scan KTP (Wajib)</label>
                <div class="upload-area" onclick="document.getElementById('buktiInput').click()" id="dropZone">
                    <svg viewBox="0 0 24 24" width="40" height="40" fill="var(--primary)" style="margin-bottom: 10px; opacity: 0.8;"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    <p id="fileNameDisplay">Klik atau seret file gambar di sini</p>
                    <span>Format: JPG, PNG (Maks. 2MB)</span>
                    <input type="file" name="bukti" id="buktiInput" accept="image/*" required onchange="handleFile(this)">
                </div>
                @error('bukti') <div class="error-msg">{{ $message }}</div> @enderror
            </div>

            <div class="full-width">
                <button type="submit" class="btn-primary btn-block">Setujui & Buat Akun</button>
            </div>

            <div class="full-width" style="text-align: center; margin-top: 15px; font-size: 14px; color: var(--text-muted);">
                Sudah punya akun? <a href="{{ route('login') }}" style="font-weight: 600;">Masuk Disini</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function handleFile(input) {
        const fileNameDisplay = document.getElementById('fileNameDisplay');
        if (input.files.length > 0) {
            fileNameDisplay.innerText = "File: " + input.files[0].name;
            fileNameDisplay.style.color = "var(--primary)";
        }
    }

    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('buktiInput');

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); }, false);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.style.borderColor = 'var(--primary)', false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.style.borderColor = '#cbd5e1', false);
    });

    dropZone.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (files.length) {
            fileInput.files = files;
            handleFile(fileInput);
        }
    }, false);
</script>
@endpush
@endsection
