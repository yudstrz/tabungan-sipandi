@extends('layouts.app')

@section('title', 'Executive Dashboard - Admin Sipandi')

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
            <div class="hero-stat-title">Real-Time Dana Rekening Bersama</div>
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

    <!-- Action Section -->
    <div class="sipandi-card" style="margin-bottom: 30px; border-left: 5px solid var(--warning);">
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
                        <th>Aksi Otoritas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pending as $t)
                    <tr>
                        <td>{{ $t->created_at->format('d/m/y H:i') }}</td>
                        <td><strong>{{ $t->anakBinaan->nama }}</strong><br><small style="color:var(--text-muted)">{{ $t->anakBinaan->nik }}</small></td>
                        <td>{{ $t->user->name }}</td>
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
                                {{ $h->user->name ?? '-' }}<br>
                                <small style="color: var(--text-muted);">{{ strtoupper($h->metode) }}</small>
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

    <!-- Daftar Anak Binaan Lengkap -->
    <div class="sipandi-card">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;">
            <h3 class="section-title">Daftar Anak Binaan ({{ $anakList->count() }} Data)</h3>
            <input type="text" id="anakSearch" class="form-input" placeholder="Cari nama atau NIK anak binaan..." style="max-width: 300px;" onkeyup="filterAnak()">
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
                    </tr>
                </thead>
                <tbody>
                    @foreach($anakList as $idx => $anak)
                    <tr class="anak-row">
                        <td>{{ $idx + 1 }}</td>
                        <td><strong>{{ $anak->nama }}</strong></td>
                        <td><code>{{ $anak->nik }}</code></td>
                        <td>{{ $anak->alamat }}</td>
                        <td style="font-weight: 700; color: var(--primary); white-space: nowrap;">Rp {{ number_format($anak->saldo, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
</script>
@endpush
