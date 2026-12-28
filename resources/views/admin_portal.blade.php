@extends('layouts.app')

@section('title', 'Panel Admin - Sipandi')

@push('styles')
<style>
    .admin-header {
        margin-bottom: 30px;
    }
    .admin-title { font-size: 28px; font-weight: 800; }
    .admin-subtitle { color: var(--text-muted); font-size: 15px; margin-top: 5px; }

    .stat-hero {
        background: var(--dark);
        color: white;
        padding: 32px;
        border-radius: var(--radius-2xl);
        margin-bottom: 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .hero-stat-title { font-size: 16px; font-weight: 600; text-transform: uppercase; color: rgba(255,255,255,0.8); letter-spacing: 1px; margin-bottom: 10px; }
    .hero-stat-value { font-size: 48px; font-weight: 800; letter-spacing: -2px; }
    
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }

    .action-btn { font-size: 12px; padding: 6px 12px; font-weight: 700; border-radius: 6px; border: none; cursor: pointer; }
    .btn-acc { background: #e6f6ee; color: #1e7e34; }
    .btn-acc:hover { background: #1e7e34; color: white; }
    .btn-reject { background: #fce8e8; color: #c82333; margin-left: 5px; }
    .btn-reject:hover { background: #c82333; color: white; }
</style>
@endpush

@section('content')
    <div class="admin-header">
        <h2 class="admin-title">Panel Admin</h2>
        <p class="admin-subtitle">Pantau dana masuk dan setujui setoran ke rekening bank utama.</p>
    </div>

    <!-- Mega Stat Card -->
    <div class="stat-hero">
        <div>
            <div class="hero-stat-title">Total Dana Rekening Bersama</div>
            <div class="hero-stat-value">Rp {{ number_format($totalBankBersama, 0, ',', '.') }}</div>
            <p style="margin-top: 10px; font-size: 14px; opacity: 0.8;">Total gabungan dari uang tunai/bank yang merupakan hak {{ \App\Models\AnakBinaan::count() }} Anak Binaan.</p>
        </div>
        <div>
            <svg width="120" height="120" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: 0.2;">
                <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white"/>
                <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- Input Setoran Manual di Kantor -->
    <div class="sipandi-card" style="margin-bottom: 28px;">
        <div class="section-header">
            <h3 class="section-title">Input Setoran Manual di Kantor</h3>
        </div>
        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
            Gunakan form ini jika orang tua/wali menyerahkan uang langsung di kantor LPKA tanpa transfer bank.
        </p>
        <form action="{{ route('admin.deposit.manual') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; align-items: end;">
                <div>
                    <label class="form-label">Anak Binaan</label>
                    <select name="anak_binaan_id" class="form-input" required>
                        <option value="">-- Pilih Anak Binaan --</option>
                        @foreach($anakList as $anak)
                            <option value="{{ $anak->id }}">{{ $anak->nama }} ({{ $anak->nik }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Nama Penyetor</label>
                    <input type="text" name="pengirim" class="form-input" placeholder="Contoh: Ibu Siti (Wali)">
                </div>
                <div>
                    <label class="form-label">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-input" min="1000" step="500" placeholder="50000" required>
                </div>
                <div>
                    <label class="form-label">Metode</label>
                    <select name="metode" class="form-input" required>
                        <option value="tunai">Tunai di Kantor</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Catatan (Opsional)</label>
                    <input type="text" name="keterangan" class="form-input" placeholder="Titipan uang saku">
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-top: 16px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-main); cursor: pointer;">
                    <input type="checkbox" name="auto_approve" value="1" checked>
                    Langsung setujui dan tambahkan ke saldo anak
                </label>
                <button type="submit" class="btn-primary">Simpan Setoran Manual</button>
            </div>
        </form>
    </div>

    <!-- Action Section -->
    <div class="sipandi-card" style="margin-bottom: 30px;">
        <div class="section-header">
            <h3 class="section-title">Antrean Validasi Top-Up <span class="badge badge-pending">{{ $pending->count() }} Menunggu</span></h3>
        </div>
        <div class="sipandi-table-wrapper">
            <table class="sipandi-table">
                <thead>
                    <tr>
                        <th>Tgl</th>
                        <th>Anak Binaan</th>
                        <th>Wali/Pengirim</th>
                        <th>Via</th>
                        <th>Nominal</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pending as $t)
                    <tr>
                        <td>{{ $t->created_at->format('d/m/y H:i') }}</td>
                        <td><strong>{{ $t->anakBinaan->nama }}</strong><br><small style="color:var(--text-muted)">{{ $t->anakBinaan->nik }}</small></td>
                        <td>
                            {{ $t->pengirim ?: ($t->user->name ?? '-') }}
                            @if($t->keterangan)
                                <br><small style="color: var(--text-muted);">{{ $t->keterangan }}</small>
                            @endif
                        </td>
                        <td><span class="badge" style="background: #e2e8f0; color: #475569;">{{ strtoupper($t->metode) }}</span></td>
                        <td style="font-weight: 700;">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                        <td>
                            @if($t->bukti)
                                <a href="data:image/jpeg;base64,{{ base64_encode($t->bukti) }}" target="_blank" style="color: var(--primary); font-size: 13px; font-weight: 600;">Lihat Bukti</a>
                            @else
                                <span style="color:#aaa; font-size: 12px;">(Instan Kasir)</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex;">
                                <form action="{{ route('admin.approve', $t->id) }}" method="POST">
                                    @csrf <button class="action-btn btn-acc">Setujui</button>
                                </form>
                                <form action="{{ route('admin.reject', $t->id) }}" method="POST">
                                    @csrf <button class="action-btn btn-reject">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 30px;">Tidak ada transaksi yang menunggu persetujuan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid-2">
        <!-- History Jajan -->
        <div class="sipandi-card">
            <div class="section-header">
                <h3 class="section-title">Riwayat Jajan Anak (POS)</h3>
            </div>
            <div style="height: 420px; overflow-y: auto;">
                <table class="sipandi-table">
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Anak</th>
                            <th>Rincian Item</th>
                            <th>Total (Rp)</th>
                            <th>Kasir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posTransactions as $pt)
                        <tr>
                            <td>
                                <strong>{{ $pt->anakBinaan->nama ?? '-' }}</strong><br>
                                <small style="color: var(--text-muted);">{{ $pt->created_at->format('d/m/y H:i') }}</small>
                            </td>
                            <td style="font-size: 12px; color: var(--text-main);">
                                @foreach($pt->details as $d)
                                    {{ $d->jumlah }}x {{ $d->barang->nama ?? 'Barang' }}@if(!$loop->last), @endif
                                @endforeach
                            </td>
                            <td style="color: var(--danger); font-weight: 600; white-space: nowrap;">- {{ number_format($pt->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $pt->kasir->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align: center;">Belum ada riwayat kantin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- History Top-Up -->
        <div class="sipandi-card">
            <div class="section-header">
                <h3 class="section-title">Riwayat Top-Up Selesai</h3>
            </div>
            <div style="height: 420px; overflow-y: auto;">
                <table class="sipandi-table">
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Anak</th>
                            <th>Wali / Metode</th>
                            <th>Total (Rp)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $h)
                        <tr>
                            <td>
                                <strong>{{ $h->anakBinaan->nama ?? '-' }}</strong><br>
                                <small style="color: var(--text-muted);">{{ $h->created_at->format('d/m/y H:i') }}</small>
                            </td>
                            <td style="font-size: 12px;">
                                {{ $h->pengirim ?: ($h->user->name ?? '-') }}<br>
                                <small style="color: var(--text-muted);">{{ strtoupper($h->metode) }}@if($h->keterangan) - {{ $h->keterangan }}@endif</small>
                            </td>
                            <td style="color: var(--success); font-weight: 600; white-space: nowrap;">+ {{ number_format($h->nominal, 0, ',', '.') }}</td>
                            <td><span class="badge badge-{{ $h->status == 'approved' ? 'approved' : 'rejected' }}">{{ $h->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align: center;">Belum ada riwayat top-up.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Daftar Anak Binaan Lengkap (CRUD) -->
    <div class="sipandi-card">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
            <h3 class="section-title">Daftar Anak Binaan ({{ $anakList->count() }} Data)</h3>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <input type="text" id="anakSearch" class="form-input" placeholder="Cari nama atau NIK..." style="width: 240px;" onkeyup="filterAnak()">
                <button type="button" class="btn-primary" onclick="openModal('modalTambahAnak')">Tambah Anak Binaan</button>
            </div>
        </div>
        <div class="sipandi-table-wrapper" style="max-height: 460px; overflow-y: auto;">
            <table class="sipandi-table" id="anakTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anak Binaan</th>
                        <th>NIK</th>
                        <th>Blok / Alamat</th>
                        <th>Saldo</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anakList as $idx => $anak)
                    <tr class="anak-row">
                        <td>{{ $idx + 1 }}</td>
                        <td><a href="{{ route('admin.anak.show', $anak->id) }}" style="color: var(--dark); font-weight: 700;">{{ $anak->nama }}</a></td>
                        <td><code>{{ $anak->nik }}</code></td>
                        <td>{{ $anak->alamat }}</td>
                        <td style="font-weight: 700; color: var(--primary); white-space: nowrap;">Rp {{ number_format($anak->saldo, 0, ',', '.') }}</td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('admin.anak.show', $anak->id) }}" class="action-btn" style="background: var(--light); color: var(--dark); border: 1px solid var(--border); display: inline-block; margin-right: 4px;">Detail</a>
                            <button type="button" class="action-btn" style="background: var(--primary-light); color: var(--primary-hover);"
                                data-url="{{ route('admin.anak.update', $anak->id) }}"
                                data-nama="{{ $anak->nama }}"
                                data-nik="{{ $anak->nik }}"
                                data-alamat="{{ $anak->alamat }}"
                                data-saldo="{{ (int) $anak->saldo }}"
                                onclick="openEditAnak(this)">Edit</button>
                            <form action="{{ route('admin.anak.destroy', $anak->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus data anak binaan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn btn-reject">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Anak Binaan -->
    <div id="modalTambahAnak" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5); z-index: 2000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: white; border-radius: var(--radius-xl); padding: 24px; width: 100%; max-width: 460px; border: 1px solid var(--border);">
            <h3 style="font-size: 18px; margin-bottom: 16px;">Tambah Anak Binaan</h3>
            <form action="{{ route('admin.anak.store') }}" method="POST" style="display: grid; gap: 12px;">
                @csrf
                <div>
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">NIK (16 digit)</label>
                    <input type="text" name="nik" class="form-input" minlength="16" maxlength="16" required>
                </div>
                <div>
                    <label class="form-label">Blok / Kamar / Alamat</label>
                    <input type="text" name="alamat" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Saldo Awal (Rp)</label>
                    <input type="number" name="saldo" class="form-input" min="0" value="0">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 6px;">
                    <button type="button" class="btn-primary-outline" style="padding: 10px 16px; border-radius: 8px; cursor: pointer;" onclick="closeModal('modalTambahAnak')">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Anak Binaan -->
    <div id="modalEditAnak" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5); z-index: 2000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: white; border-radius: var(--radius-xl); padding: 24px; width: 100%; max-width: 460px; border: 1px solid var(--border);">
            <h3 style="font-size: 18px; margin-bottom: 16px;">Edit Data Anak Binaan</h3>
            <form id="formEditAnak" method="POST" style="display: grid; gap: 12px;">
                @csrf @method('PUT')
                <div>
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" id="editNama" name="nama" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">NIK (16 digit)</label>
                    <input type="text" id="editNik" name="nik" class="form-input" minlength="16" maxlength="16" required>
                </div>
                <div>
                    <label class="form-label">Blok / Kamar / Alamat</label>
                    <input type="text" id="editAlamat" name="alamat" class="form-input" required>
                </div>
                <div>
                    <label class="form-label">Saldo (Rp)</label>
                    <input type="number" id="editSaldo" name="saldo" class="form-input" min="0" required>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 6px;">
                    <button type="button" class="btn-primary-outline" style="padding: 10px 16px; border-radius: 8px; cursor: pointer;" onclick="closeModal('modalEditAnak')">Batal</button>
                    <button type="submit" class="btn-primary">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function filterAnak() {
        const q = document.getElementById('anakSearch').value.toLowerCase();
        document.querySelectorAll('#anakTable .anak-row').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
        });
    }
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
    }
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
    function openEditAnak(btn) {
        document.getElementById('formEditAnak').action = btn.dataset.url;
        document.getElementById('editNama').value = btn.dataset.nama;
        document.getElementById('editNik').value = btn.dataset.nik;
        document.getElementById('editAlamat').value = btn.dataset.alamat;
        document.getElementById('editSaldo').value = btn.dataset.saldo;
        openModal('modalEditAnak');
    }
</script>
@endpush
