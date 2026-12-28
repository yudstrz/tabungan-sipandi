@extends('layouts.app')

@section('title', 'Detail Anak Binaan - ' . $anak->nama)

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
        <div>
            <a href="{{ route('admin.portal') }}" style="font-size: 13px; font-weight: 600; color: var(--primary); display: inline-block; margin-bottom: 8px;">&larr; Kembali ke Panel Admin</a>
            <h2 style="font-size: 28px; font-weight: 800; color: var(--dark);">{{ $anak->nama }}</h2>
            <p style="font-size: 14px; color: var(--text-muted); margin-top: 4px;">
                NIK: <code>{{ $anak->nik }}</code> | {{ $anak->alamat }}
            </p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="sipandi-card" style="padding: 20px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">Saldo Saat Ini</div>
            <div style="font-size: 26px; font-weight: 800; color: var(--primary); margin-top: 6px;">Rp {{ number_format($anak->saldo, 0, ',', '.') }}</div>
        </div>
        <div class="sipandi-card" style="padding: 20px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">Total Masuk (Disetujui)</div>
            <div style="font-size: 26px; font-weight: 800; color: var(--success); margin-top: 6px;">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
        </div>
        <div class="sipandi-card" style="padding: 20px;">
            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-muted);">Total Belanja Koperasi</div>
            <div style="font-size: 26px; font-weight: 800; color: var(--danger); margin-top: 6px;">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Orang Tua / Wali Terhubung -->
    <div class="sipandi-card" style="margin-bottom: 24px;">
        <div class="section-header">
            <h3 class="section-title">Orang Tua / Wali Terhubung</h3>
        </div>
        @if($anak->parents->count() > 0)
            <div class="sipandi-table-wrapper">
                <table class="sipandi-table">
                    <thead>
                        <tr>
                            <th>Nama Wali</th>
                            <th>Email</th>
                            <th>NIK</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($anak->parents as $parent)
                        <tr>
                            <td><strong>{{ $parent->name }}</strong></td>
                            <td>{{ $parent->email }}</td>
                            <td><code>{{ $parent->nik ?? '-' }}</code></td>
                            <td>{{ $parent->alamat ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="font-size: 14px; color: var(--text-muted);">Belum ada akun orang tua/wali yang terhubung dengan anak binaan ini.</p>
        @endif
    </div>

    <!-- Riwayat Belanja Koperasi (POS) -->
    <div class="sipandi-card" style="margin-bottom: 24px;">
        <div class="section-header">
            <h3 class="section-title">Riwayat Belanja Koperasi (POS) — {{ $purchases->count() }} Transaksi</h3>
        </div>
        <div style="display: grid; gap: 12px;">
            @forelse($purchases as $purchase)
                <div style="border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 14px 16px; background: white;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding-bottom: 10px; border-bottom: 1px solid var(--border);">
                        <div>
                            <div style="font-size: 14px; font-weight: 700; color: var(--dark);">{{ $purchase->created_at->format('d M Y, H:i') }} WIB</div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">Kasir: {{ $purchase->kasir->name ?? '-' }} | {{ $purchase->details->sum('jumlah') }} item</div>
                        </div>
                        <div style="font-size: 15px; font-weight: 700; color: var(--danger); white-space: nowrap;">- Rp {{ number_format($purchase->total_harga, 0, ',', '.') }}</div>
                    </div>
                    <div style="margin-top: 10px; display: grid; gap: 6px;">
                        @foreach($purchase->details as $d)
                            <div style="display: flex; justify-content: space-between; gap: 12px; font-size: 13px;">
                                <span><strong>{{ $d->barang->nama ?? 'Barang' }}</strong> <span style="color: var(--text-muted);">({{ $d->jumlah }} x Rp {{ number_format($d->harga_satuan, 0, ',', '.') }})</span></span>
                                <span style="white-space: nowrap;">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p style="font-size: 14px; color: var(--text-muted);">Belum ada riwayat belanja koperasi.</p>
            @endforelse
        </div>
    </div>

    <!-- Riwayat Setoran / Top-Up -->
    <div class="sipandi-card">
        <div class="section-header">
            <h3 class="section-title">Riwayat Setoran / Top-Up — {{ $transactions->count() }} Transaksi</h3>
        </div>
        <div class="sipandi-table-wrapper">
            <table class="sipandi-table">
                <thead>
                    <tr>
                        <th>Tanggal &amp; Jam</th>
                        <th>Penyetor</th>
                        <th>Metode</th>
                        <th>Catatan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    @php
                        $statusLabel = $trx->status === 'approved' ? 'Disetujui' : ($trx->status === 'pending' ? 'Menunggu' : 'Ditolak');
                        $statusClass = $trx->status === 'approved' ? 'approved' : ($trx->status === 'pending' ? 'pending' : 'rejected');
                    @endphp
                    <tr>
                        <td style="white-space: nowrap;">{{ $trx->created_at->format('d M Y, H:i') }} WIB</td>
                        <td>{{ $trx->pengirim ?: ($trx->user->name ?? '-') }}</td>
                        <td>{{ strtoupper($trx->metode) }}</td>
                        <td>{{ $trx->keterangan ?? '-' }}</td>
                        <td style="font-weight: 700; color: var(--success); white-space: nowrap;">+ Rp {{ number_format($trx->nominal, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $statusClass }}">{{ $statusLabel }}</span></td>
                        <td>
                            @if($trx->bukti)
                                <a href="data:image/jpeg;base64,{{ base64_encode($trx->bukti) }}" target="_blank" style="color: var(--primary); font-weight: 600; font-size: 13px;">Lihat</a>
                            @else
                                <span style="color: var(--text-muted); font-size: 12px;">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 20px;">Belum ada riwayat setoran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
