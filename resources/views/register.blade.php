<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Tabungan Sipandi</title>
    <!-- Modern Font dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Warna utama sesuai request kombinasi awal */
            --primary: #007bff;
            --primary-hover: #0056b3;
            --bg-color: #f8f9fa;
            
            /* Warna tambahan */
            --text-color: #333333;
            --border-color: #e0e0e0;
            --input-bg: #ffffff;
            --error-color: #dc3545;
            --success-color: #28a745;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background-color: #ffffff;
            width: 100%;
            max-width: 480px; /* Ukuran pas untuk fokus form */
            padding: 40px;
            border-radius: 16px;
            /* Soft shadow (Glassmorphism inspired depth) */
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: var(--primary);
            font-size: 28px;
            letter-spacing: -0.5px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 500;
            font-size: 14px;
        }
        
        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(220, 53, 69, 0.2);
            text-align: left;
        }

        .alert-danger ul {
            margin-left: 20px;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #4a4a4a;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            background-color: var(--input-bg);
            transition: all 0.3s ease;
            color: var(--text-color);
        }

        .form-control::placeholder {
            color: #adb5bd;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.15);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* Custom File Upload Styling */
        .file-upload-wrapper {
            position: relative;
            width: 100%;
            border: 2px dashed var(--border-color);
            border-radius: 10px;
            padding: 25px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: rgba(0, 123, 255, 0.02);
            overflow: hidden;
        }

        .file-upload-wrapper:hover {
            border-color: var(--primary);
            background-color: rgba(0, 123, 255, 0.05);
        }

        .file-upload-wrapper input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .file-upload-text {
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
            position: relative;
            z-index: 1;
        }
        
        .file-upload-text span {
            display: block;
            color: #6c757d;
            font-size: 12px;
            margin-top: 8px;
            font-weight: 400;
        }

        .file-upload-text svg {
            width: 32px;
            height: 32px;
            margin-bottom: 10px;
            fill: var(--primary);
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(0, 123, 255, 0.3);
        }

        /* Responsif untuk layar HP Desktop/Mobile */
        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
                border-radius: 12px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            }
            h2 {
                font-size: 24px;
                margin-bottom: 25px;
            }
            .form-control {
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register Sipandi</h2>
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Oops! Terdapat kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap Anda" value="{{ old('nama') }}" required>
            </div>
            
            <div class="form-group">
                <label for="nik">Nomor Induk Kependudukan (NIK)</label>
                <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan 16 digit NIK" maxlength="16" value="{{ old('nik') }}" required>
            </div>
            
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com" value="{{ old('email') }}" required>
            </div>
            
            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" class="form-control" placeholder="Masukkan alamat lengkap (mis: Nama Jalan, RT/RW, Kota)" required>{{ old('alamat') }}</textarea>
            </div>
            
            <div class="form-group">
                <label>Bukti Identitas / Pendaftaran</label>
                <div class="file-upload-wrapper" id="fileWrapper">
                    <div class="file-upload-text" id="fileText">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"></path>
                        </svg><br>
                        Klik atau Drag & Drop file di sini
                        <span>Format: JPG, PNG, PDF (Maks 2MB)</span>
                    </div>
                    <input type="file" id="bukti" name="bukti" required onchange="updateFileName(this)">
                </div>
            </div>
            
            <button type="submit" class="btn-submit">Daftar Sekarang</button>
        </form>
    </div>

    <!-- Script Interaksi File Upload -->
    <script>
        function updateFileName(input) {
            const textElement = document.getElementById('fileText');
            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                textElement.innerHTML = `<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><br>File terpilih:<br><strong style="color:#333; word-break: break-all; margin-top:5px; display:inline-block;">${fileName}</strong>`;
            } else {
                textElement.innerHTML = `<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"></path></svg><br>Klik atau Drag & Drop file di sini<span>Format: JPG, PNG, PDF (Maks 2MB)</span>`;
            }
        }

        const wrapper = document.getElementById('fileWrapper');
        wrapper.addEventListener('dragover', (e) => {
            e.preventDefault();
            wrapper.style.borderColor = 'var(--primary)';
            wrapper.style.backgroundColor = 'rgba(0, 123, 255, 0.1)';
        });
        wrapper.addEventListener('dragleave', (e) => {
            e.preventDefault();
            wrapper.style.borderColor = 'var(--border-color)';
            wrapper.style.backgroundColor = 'rgba(0, 123, 255, 0.02)';
        });
        wrapper.addEventListener('drop', (e) => {
            wrapper.style.borderColor = 'var(--border-color)';
            wrapper.style.backgroundColor = 'rgba(0, 123, 255, 0.02)';
        });
    </script>
</body>
</html>
