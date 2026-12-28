<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Nasabah - Tabungan Sipandi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #007bff;
            --primary-hover: #0056b3;
            --bg-color: #f8f9fa;
            --text-color: #333333;
            --border-color: #e0e0e0;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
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
            padding: 40px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        h2 {
            font-weight: 700;
            color: var(--primary);
            font-size: 28px;
            letter-spacing: -0.5px;
        }

        .search-wrapper {
            position: relative;
            flex-grow: 1;
            max-width: 400px;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 40px;
            border-radius: 10px;
            border: 1.5px solid var(--border-color);
            background-color: white;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            fill: #adb5bd;
            width: 18px;
            height: 18px;
        }

        .btn-add {
            padding: 12px 20px;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-add:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* Desktop Table View */
        .table-responsive {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #f1f3f5;
        }

        th {
            padding: 16px 20px;
            font-weight: 600;
            color: #4a4a4a;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f3f5;
            font-size: 14px;
            color: #555;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: rgba(0, 123, 255, 0.02);
        }

        .action-btns {
            display: flex;
            gap: 10px;
        }

        .btn-icon {
            padding: 8px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-view { background-color: #e7f3ff; fill: var(--primary); }
        .btn-view:hover { background-color: var(--primary); fill: white; }

        .btn-edit { background-color: #f8f9fa; fill: #6c757d; }
        .btn-edit:hover { background-color: #6c757d; fill: white; }

        .btn-delete { background-color: #fff0f0; fill: var(--danger-color); }
        .btn-delete:hover { background-color: var(--danger-color); fill: white; }

        /* Mobile Card View (Hidden by default) */
        .mobile-cards {
            display: none;
            flex-direction: column;
            gap: 15px;
        }

        .member-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-left: 4px solid var(--primary);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .card-name { font-weight: 700; color: var(--text-color); font-size: 16px; }
        .card-nik { font-size: 13px; color: #6c757d; margin-top: 2px; }

        .card-info {
            font-size: 13px;
            color: #555;
            margin-bottom: 8px;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .card-actions {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f1f3f5;
            display: flex;
            gap: 10px;
        }

        /* Modal Styling */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            padding: 30px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            position: relative;
            animation: modalScale 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes modalScale {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-header {
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #adb5bd;
        }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #4a4a4a; }
        .form-control { width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid var(--border-color); font-size: 14px; }
        .form-control:focus { outline: none; border-color: var(--primary); }

        .btn-save {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .img-preview {
            width: 100%;
            border-radius: 10px;
            max-height: 400px;
            object-fit: contain;
            background: #f8f9fa;
        }

        /* Responsiveness Toggles */
        @media (max-width: 768px) {
            .table-responsive { display: none; }
            .mobile-cards { display: flex; }
            .header-section { flex-direction: column; align-items: stretch; text-align: center; }
            .search-wrapper { max-width: none; }
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            background: var(--success-color);
            color: white;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="header-section">
            <h2>Daftar Nasabah</h2>
            <div class="search-wrapper">
                <svg class="search-icon" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <input type="text" class="search-input" id="searchBox" placeholder="Cari nama atau NIK..." onkeyup="liveSearch()">
            </div>
            <a href="{{ route('register') }}" class="btn-add">+ Daftar Baru</a>
        </div>

        <!-- Tabel Desktop -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Nasabah</th>
                        <th>NIK</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="memberTableBody">
                    @foreach ($users as $user)
                    <tr class="member-row">
                        <td><strong>{{ $user->nama }}</strong></td>
                        <td><code>{{ $user->nik }}</code></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($user->alamat, 30) }}</td>
                        <td>
                            <div class="action-btns">
                                <button class="btn-icon btn-view" title="Lihat Bukti" data-url="{{ route('members.bukti', $user->id) }}" data-name="{{ $user->nama }}" onclick="viewBukti(this.dataset.url, this.dataset.name)">
                                    <svg viewBox="0 0 24 24" width="18" height="18"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                                </button>
                                <button class="btn-icon btn-edit" title="Edit Data" data-user="{{ json_encode($user) }}" onclick="editUser(JSON.parse(this.dataset.user))">
                                    <svg viewBox="0 0 24 24" width="18" height="18"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </button>
                                <form action="{{ route('members.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus data nasabah ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon btn-delete" title="Hapus">
                                        <svg viewBox="0 0 24 24" width="18" height="18"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Kartu Mobile -->
        <div class="mobile-cards" id="mobileCards">
            @foreach ($users as $user)
            <div class="member-card member-row">
                <div class="card-header">
                    <div>
                        <div class="card-name">{{ $user->nama }}</div>
                        <div class="card-nik">NIK: {{ $user->nik }}</div>
                    </div>
                </div>
                <div class="card-info">
                   <strong>Email:</strong> {{ $user->email }}
                </div>
                <div class="card-info">
                   <strong>Alamat:</strong> {{ \Illuminate\Support\Str::limit($user->alamat, 50) }}
                </div>
                <div class="card-actions">
                    <button class="btn-icon btn-view" data-url="{{ route('members.bukti', $user->id) }}" data-name="{{ $user->nama }}" onclick="viewBukti(this.dataset.url, this.dataset.name)">
                        <svg viewBox="0 0 24 24" width="18" height="18"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                    </button>
                    <button class="btn-icon btn-edit" data-user="{{ json_encode($user) }}" onclick="editUser(JSON.parse(this.dataset.user))">
                        <svg viewBox="0 0 24 24" width="18" height="18"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                    </button>
                    <form action="{{ route('members.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-icon btn-delete">
                            <svg viewBox="0 0 24 24" width="18" height="18"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="editTitle">Edit Nasabah</h3>
                <button class="btn-close" onclick="closeModal('editModal')">&times;</button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="editNama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik" id="editNik" class="form-control" maxlength="16" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="editEmail" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" id="editAlamat" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <!-- Modal Lihat Bukti -->
    <div class="modal" id="viewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="viewTitle">Bukti Pendaftaran</h3>
                <button class="btn-close" onclick="closeModal('viewModal')">&times;</button>
            </div>
            <img src="" id="buktiImg" class="img-preview" alt="Bukti">
        </div>
    </div>

    <script>
        function liveSearch() {
            let input = document.getElementById('searchBox').value.toLowerCase();
            let rows = document.querySelectorAll('.member-row');
            
            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(input) ? '' : 'none';
            });
        }

        function viewBukti(url, nama) {
            document.getElementById('viewTitle').innerText = 'Bukti: ' + nama;
            document.getElementById('buktiImg').src = url;
            document.getElementById('viewModal').style.display = 'flex';
        }

        function editUser(user) {
            document.getElementById('editForm').action = "/members/" + user.id;
            document.getElementById('editNama').value = user.nama;
            document.getElementById('editNik').value = user.nik;
            document.getElementById('editEmail').value = user.email;
            document.getElementById('editAlamat').value = user.alamat;
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
