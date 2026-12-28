@extends('layouts.app')

@section('title', 'Dashboard Orang Tua - Sipandi')

@push('styles')
<style>
    .dashboard-header {
        display: flex; justify-content: space-between; align-items: flex-end;
        margin-bottom: 30px;
    }
    .welcome-text h2 { font-size: 28px; font-weight: 800; letter-spacing: -0.5px; }
    .welcome-text p { color: var(--text-muted); font-size: 15px; margin-top: 5px; }

    .stat-cards {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;
        margin-bottom: 40px;
    }
    .stat-card {
        background: white; border-radius: var(--radius-xl); padding: 25px;
        box-shadow: var(--shadow-md); border: 1px solid var(--border);
        display: flex; flex-direction: column; justify-content: space-between;
    }
    .stat-title { font-size: 14px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
    .stat-value { font-size: 32px; font-weight: 800; color: var(--dark); letter-spacing: -1px; }

    .main-grid {
        display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px;
    }

    .transaction-list { display: flex; flex-direction: column; gap: 15px; }
    .transaction-item {
        display: flex; justify-content: space-between; align-items: center;
        padding: 15px; border-radius: var(--radius-md); background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .t-left { display: flex; gap: 15px; align-items: center; }
    .t-icon { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .t-icon.in { background: #e6f6ee; color: #1e7e34; }
    .t-icon.out { background: #fce8e8; color: #c82333; }
    .t-info h4 { font-size: 15px; font-weight: 600; color: var(--dark); margin-bottom: 3px; }
    .t-info p { font-size: 12px; color: var(--text-muted); }
    .t-right { text-align: right; }
    .t-amount { font-size: 15px; font-weight: 700; }
    .t-amount.in { color: #1e7e34; }
    .t-amount.out { color: #c82333; }

    .bank-warning {
        background: #ebf5ff; border: 1px solid #b8daff; border-left: 4px solid var(--primary);
        padding: 15px; border-radius: var(--radius-md); margin-bottom: 20px;
    }
    .bank-warning h4 { color: #004085; font-size: 14px; margin-bottom: 5px; }
    .bank-warning p { color: #004085; font-size: 13px; margin: 0; line-height: 1.5; }

    @media (max-width: 900px) { .main-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    <div class="dashboard-header">
        <div class="welcome-text">
            <h2>Dashboard Keuangan Anak</h2>
            <p>Pantau saldo, pengeluaran jajan, dan tabungan masuk.</p>
        </div>
        <div>
            @if($children->count() > 1)
                <select class="form-input" style="width: auto; padding: 10px 15px;" onchange="if(this.value) window.location.href=this.value;">
                    @foreach($children as $child)
                        <option value="{{ route('parent.portal', ['anak_id' => $child->id]) }}" {{ (isset($activeChild) && $activeChild->id === $child->id) ? 'selected' : '' }}>
                            {{ $child->nama }} (Rp {{ number_format($child->saldo, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            @endif
        </div>
    </div>

    @php
        $activeChild = $activeChild ?? $children->first();
    @endphp

    @if(!$activeChild)
        <div class="sipandi-card" style="text-align: center; padding: 50px;">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="2" style="margin-bottom: 15px;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            <h3>Belum Ada Anak Binaan Terhubung</h3>
            <p style="color: var(--text-muted); margin-top: 10px; margin-bottom: 20px;">Anda perlu menghubungkan akun dengan NIK Anak Binaan terlebih dahulu.</p>
            <button class="btn-primary" onclick="document.getElementById('attachModal').style.display='block'">+ Hubungkan NIK Anak</button>
        </div>
    @else
        <div class="stat-cards">
            <div class="stat-card">
                <div class="stat-title">Total Saldo {{ $activeChild->nama }}</div>
                <div class="stat-value" style="color: var(--primary);">Rp {{ number_format($activeChild->saldo, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Pengeluaran (Bulan Ini)</div>
                <div class="stat-value" style="color: var(--danger);">
                    Rp {{ number_format($purchases->sum('total_harga'), 0, ',', '.') }}
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Tabungan Pending</div>
                <div class="stat-value" style="color: var(--warning);">
                    Rp {{ number_format($myTransactions->where('status', 'pending')->sum('nominal'), 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="main-grid">
            <!-- Left: Riwayat POS (Jajan) & Tabungan -->
            <div class="sipandi-card">
                <div class="section-header">
                    <h3 class="section-title">Riwayat Transaksi Terakhir</h3>
                </div>
                
                <div class="transaction-list">
                    @forelse($purchases as $purchase)
                        <div class="transaction-item">
                            <div class="t-left">
                                <div class="t-icon out">-</div>
                                <div class="t-info">
                                    <h4>Belanja Kantin (POS) - {{ $purchase->anakBinaan->nama ?? $activeChild->nama }}</h4>
                                    <p>{{ $purchase->created_at->format('d M Y, H:i') }} | Kasir: {{ $purchase->kasir->name ?? '-' }}</p>
                                    @if($purchase->details->count() > 0)
                                        <p style="font-size: 12px; color: var(--text-main); margin-top: 3px;">
                                            @foreach($purchase->details as $d)
                                                {{ $d->jumlah }}x {{ $d->barang->nama ?? 'Barang' }}@if(!$loop->last), @endif
                                            @endforeach
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="t-right">
                                <div class="t-amount out">- Rp {{ number_format($purchase->total_harga, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 20px; color: #999; font-size: 14px;">Belum ada riwayat belanja kantin untuk {{ $activeChild->nama }}.</div>
                    @endforelse

                    @forelse($myTransactions as $trx)
                        <div class="transaction-item">
                            <div class="t-left">
                                <div class="t-icon in">+</div>
                                <div class="t-info">
                                    <h4>Setor Tabungan ({{ ucfirst($trx->metode) }}) - {{ $activeChild->nama }}</h4>
                                    <p>{{ $trx->created_at->format('d M Y, H:i') }} | Status: <span class="badge badge-{{ $trx->status == 'approved' ? 'approved' : ($trx->status == 'pending' ? 'pending' : 'rejected') }}">{{ $trx->status }}</span></p>
                                </div>
                            </div>
                            <div class="t-right">
                                <div class="t-amount in">+ Rp {{ number_format($trx->nominal, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 14px; color: #999; font-size: 13px;">Belum ada riwayat setoran untuk {{ $activeChild->nama }}.</div>
                    @endforelse
                </div>
            </div>

            <!-- Right: Kirim Uang Form -->
            <div class="sipandi-card">
                <div class="section-header">
                    <h3 class="section-title">Kirim Uang (Top-Up)</h3>
                </div>

                <div class="bank-warning">
                    <h4>PENTING: Rekening Resmi Tabungan SIPANDI LPKA</h4>
                    <p>
                        Jika memilih metode <strong>Transfer Bank</strong>, mohon transfer ke rekening resmi berikut:<br>
                        <strong>Bank BRI: 0123-456-7890123</strong><br>
                        <strong>A/N: Koperasi &amp; Tabungan SIPANDI LPKA</strong><br>
                        <em>Abaikan permintaan transfer ke rekening selain yang tertera di atas untuk menghindari penipuan.</em>
                    </p>
                </div>

                <form action="{{ route('parent.send') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="anak_binaan_id" value="{{ $activeChild->id }}">

                    <div style="margin-bottom: 15px;">
                        <label class="form-label">Nominal Top-Up (Rp)</label>
                        <input type="number" name="nominal" class="form-input" placeholder="Contoh: 50000" min="1000" required>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode" class="form-input" required>
                            <option value="transfer">Transfer Bank Resmi Sipandi</option>
                            <option value="tunai">Tunai ke Kasir LPKA</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label class="form-label">Unggah Bukti</label>
                        <input type="file" name="bukti" class="form-input" required style="padding: 9px;">
                        <small style="color: #888; display: block; margin-top: 5px;">* Wajib unggah struk transfer/bukti serah terima tunai.</small>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%;">Kirim Permintaan Acc</button>
                    <button type="button" onclick="document.getElementById('attachModal').style.display='block'" style="width: 100%; display: block; text-align: center; margin-top: 15px; font-size: 13px; color: var(--primary); font-weight: 600; text-decoration: none; background: none; border: none; cursor: pointer;">+ Hubungkan Anak Lain</button>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Hubungkan Anak -->
    <div id="attachModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: var(--radius-xl); max-width: 400px; width: 100%; margin: 100px auto;">
            <h3 style="margin-bottom: 15px; text-align: center;">Hubungkan NIK Anak</h3>
            <form action="{{ route('parent.children.attach') }}" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label class="form-label">Masukkan 16 Digit NIK</label>
                    <input type="text" name="nik_anak" class="form-input" placeholder="NIK Anak Binaan" required>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; margin-bottom: 10px;">Verifikasi & Hubungna</button>
                <button type="button" onclick="document.getElementById('attachModal').style.display='none'" class="btn-primary-outline" style="width: 100%; border: none;">Batal</button>
            </form>
        </div>
    </div>
@endsection
