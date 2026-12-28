<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sipandi - Tabungan Anak Binaan')</title>
    <!-- Modern Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Design Tokens */
        :root {
            --primary: #0d6efd;
            --primary-hover: #0a58ca;
            --primary-light: #eff6ff;
            --secondary: #475569;
            --success: #15803d;
            --danger: #b91c1c;
            --warning: #b45309;
            --dark: #0f172a;
            --light: #f8fafc;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;

            --border: #e2e8f0;
            --shadow-sm: 0 1px 2px 0 rgba(15, 23, 42, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 10px 15px -3px rgba(15, 23, 42, 0.08);
            --shadow-float: 0 12px 24px -6px rgba(15, 23, 42, 0.12);

            --radius-md: 8px;
            --radius-lg: 10px;
            --radius-xl: 12px;
            --radius-2xl: 16px;
        }

        /* Global Reset & Base Styles */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }
        
        a { text-decoration: none; color: var(--primary); transition: color 0.2s; }
        a:hover { color: var(--primary-hover); }
        ul { list-style: none; }

        /* Typography */
        h1, h2, h3, h4, h5, h6 { font-weight: 700; color: var(--dark); line-height: 1.2; }

        /* Navbar Styling */
        .navbar {
            background-color: white;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-brand {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .nav-link {
            color: var(--secondary);
            font-weight: 500;
            font-size: 14px;
            padding: 8px 12px;
            border-radius: var(--radius-md);
        }
        .nav-link:hover {
            color: var(--primary);
            background-color: var(--primary-light);
        }
        .btn-primary-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: var(--radius-lg);
            font-weight: 600;
            font-size: 14px;
            background: transparent;
        }
        .btn-primary-outline:hover { background: var(--primary); color: white; }
        
        .btn-primary {
            background: var(--primary);
            color: white !important;
            padding: 10px 20px;
            border-radius: var(--radius-lg);
            font-weight: 600;
            font-size: 14px;
            border: none;
            cursor: pointer;
            box-shadow: var(--shadow-md);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* User Dropdown Profile (Simple) */
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .user-greeting { font-size: 13px; color: var(--text-muted); text-align: right; line-height: 1.2;}
        .user-greeting span { display: block; font-weight: 700; color: var(--dark); font-size: 14px; }
        .btn-logout {
            background: white; border: 1.5px solid var(--border);
            color: var(--secondary); padding: 8px 15px; border-radius: var(--radius-md);
            font-weight: 600; font-size: 13px; cursor: pointer; transition: 0.2s;
        }
        .btn-logout:hover { background: var(--danger); color: white; border-color: var(--danger); }

        /* Main Content Area */
        main {
            flex-grow: 1;
            padding: 40px 20px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            animation: fadeIn 0.4s ease-out;
        }

        /* Footer */
        .footer {
            background-color: white;
            border-top: 1px solid var(--border);
            padding: 30px 20px;
            margin-top: auto;
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer-text { font-size: 13px; color: var(--text-muted); }
        .footer-links { display: flex; gap: 20px; }
        .footer-links a { font-size: 13px; color: var(--secondary); }

        /* Card Unified Style */
        .sipandi-card {
            background: white;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-lg);
            padding: 35px;
            border: 1px solid rgba(0,0,0,0.02);
        }
        .section-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px;
        }
        .section-title { font-size: 20px; font-weight: 700; color: var(--dark); }

        /* Form Elements Unified */
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 8px; }
        .form-input {
            width: 100%; padding: 12px 16px; font-size: 14px;
            border: 1.5px solid var(--border); border-radius: var(--radius-lg);
            transition: all 0.2s; background-color: #fcfcfc;
        }
        .form-input:focus {
            outline: none; border-color: var(--primary);
            background-color: white; box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        
        /* Alerts */
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid var(--success); padding: 15px 20px; border-radius: var(--radius-md); margin-bottom: 25px; font-size: 14px; font-weight: 500; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid var(--danger); padding: 15px 20px; border-radius: var(--radius-md); margin-bottom: 25px; font-size: 14px; font-weight: 500; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-container { flex-direction: column; padding: 15px; height: auto; gap: 15px; }
            .footer-content { flex-direction: column; text-align: center; gap: 10px; }
            .user-profile { width: 100%; justify-content: space-between; }
        }
        
        /* Table Styles (For Admin & Kasir) */
        .sipandi-table-wrapper { overflow-x: auto; background: white; border-radius: var(--radius-xl); box-shadow: var(--shadow-md); }
        .sipandi-table { width: 100%; border-collapse: collapse; text-align: left; }
        .sipandi-table th { background: #f8f9fa; padding: 16px 20px; font-size: 12px; font-weight: 700; color: #6e7681; text-transform: uppercase; border-bottom: 1px solid var(--border); white-space: nowrap; }
        .sipandi-table td { padding: 18px 20px; font-size: 14px; color: var(--text-main); border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .sipandi-table tbody tr:hover td { background-color: #f8fafc; }
        
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-pending { background-color: #fff8e6; color: #b78a00; }
        .badge-approved { background-color: #e6f6ee; color: #1e7e34; }
        .badge-rejected { background-color: #fce8e8; color: #c82333; }

    </style>

    <!-- Custom Injections per page -->
    @stack('styles')
</head>
<body>

    <!-- Professional Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ url('/') }}" class="nav-brand">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21ZM12 23C18.0751 23 23 18.0751 23 12C23 5.92487 18.0751 1 12 1C5.92487 1 1 5.92487 1 12C1 18.0751 5.92487 23 12 23Z" fill="var(--primary)"/>
                    <path d="M12 16.5C14.4853 16.5 16.5 14.4853 16.5 12C16.5 9.51472 14.4853 7.5 12 7.5C9.51472 7.5 7.5 9.51472 7.5 12C7.5 14.4853 9.51472 16.5 12 16.5Z" fill="var(--primary)"/>
                </svg>
                Sipandi
            </a>

            <div class="nav-menu">
                <a href="{{ url('/') }}" class="nav-link" style="font-weight: 500;">Penjelasan</a>
                <a href="{{ route('demo.index') }}" class="nav-link" style="font-weight: 600; color: var(--primary);">Demo Aplikasi</a>

                @guest
                    <a href="{{ route('login') }}" class="nav-link" style="font-weight: 600;">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar Akun Baru</a>
                @endguest

                @auth
                    <div class="user-profile">
                        <div class="user-greeting">
                            Halo,
                            <span>{{ Auth::user()->name }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: -2px; margin-right: 4px;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Content Area -->
    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        
        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin-left: 15px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Standard Professional Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-text">
                &copy; {{ date('Y') }} Tabungan Anak Binaan Sipandi. Hak Cipta Dilindungi.
            </div>
            <div class="footer-links">
                <a href="#">Pusat Bantuan</a>
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>

    <!-- Custom Scripts -->
    @stack('scripts')
</body>
</html>
