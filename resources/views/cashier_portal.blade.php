@extends('layouts.app')

@section('title', 'Sistem POS Kasir - Sipandi')

@push('styles')
<style>
    .cashier-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; }
    .welcome-text h2 { font-size: 28px; font-weight: 800; }
    .welcome-text p { color: var(--text-muted); font-size: 15px; margin-top: 5px; }

    /* Tabs Styling */
    .nav-tabs { display: flex; border-bottom: 2px solid var(--border); margin-bottom: 30px; gap: 20px; }
    .nav-tab {
        padding: 12px 20px; font-size: 15px; font-weight: 600; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: 0.2s; margin-bottom: -2px; background: none; border-top: none; border-left: none; border-right: none;
    }
    .nav-tab:hover { color: var(--primary); }
    .nav-tab.active { color: var(--primary); border-bottom-color: var(--primary); }
    .tab-content { display: none; animation: fadeIn 0.4s ease-out; }
    .tab-content.active { display: block; }

    /* POS Grid (Tab 1) */
    .pos-layout { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 24px; align-items: start; }
    .pos-layout > * { min-width: 0; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 16px; }
    @media (max-width: 960px) { .pos-layout { grid-template-columns: 1fr; } .cart-sidebar { position: static; height: auto; } }
    .product-card {
        background: white; border-radius: var(--radius-xl); overflow: hidden; border: 1px solid var(--border); cursor: pointer; transition: 0.2s; position: relative;
    }
    .product-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: var(--primary); }
    .product-img { width: 100%; height: 140px; object-fit: cover; background: #f0f0f0; }
    .product-info { padding: 15px; }
    .p-title { font-size: 14px; font-weight: 700; color: var(--dark); margin-bottom: 5px; line-height: 1.3; }
    .p-price { font-size: 15px; font-weight: 800; color: var(--primary); }
    .p-stock { position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.95); padding: 4px 8px; border-radius: 8px; font-size: 11px; font-weight: 700; box-shadow: var(--shadow-sm); }
    .p-stock.is-low { color: var(--danger); }
    .p-stock.is-ok { color: var(--success); }
    
    /* Cart Sidebar */
    .cart-sidebar { background: white; border-radius: var(--radius-xl); border: 1px solid var(--border); display: flex; flex-direction: column; height: calc(100vh - 180px); position: sticky; top: 90px; }
    .cart-header { padding: 20px; border-bottom: 1px solid var(--border); background: var(--light); border-radius: var(--radius-xl) var(--radius-xl) 0 0; }
    .cart-header h3 { font-size: 18px; margin-bottom: 15px; }
    .user-select { width: 100%; padding: 10px; border-radius: var(--radius-md); border: 1.5px solid var(--primary); font-size: 14px; outline: none; }
    
    .cart-items { flex-grow: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 15px; }
    .cart-item { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 10px; }
    .ci-name { font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 4px;}
    .ci-price { font-size: 12px; color: var(--text-muted); }
    .ci-qty-controls { display: flex; align-items: center; gap: 8px; }
    .qty-btn { background: #f1f5f9; border: none; width: 24px; height: 24px; border-radius: 6px; cursor: pointer; font-weight: 700; color: var(--dark); }
    .qty-btn:hover { background: #cbd5e1; }
    
    .cart-footer { padding: 20px; border-top: 1px solid var(--border); background: var(--light); border-radius: 0 0 var(--radius-xl) var(--radius-xl); }
    .cart-total-row { display: flex; justify-content: space-between; font-size: 18px; font-weight: 800; margin-bottom: 15px; color: var(--dark); }
    
    @media (max-width: 900px) { .pos-layout { grid-template-columns: 1fr; } .cart-sidebar { height: auto; position: static; } }
</style>
@endpush

@section('content')
    <div class="cashier-header">
        <div class="welcome-text">
            <h2>Kasir Koperasi (POS)</h2>
            <p>Catat belanja kantin, atur stok barang, dan terima setoran tunai anak binaan.</p>
        </div>
    </div>

    <!-- TABS -->
    <div class="nav-tabs">
        <button class="nav-tab active" onclick="switchTab('pos')">Mesin Kasir (POS)</button>
        <button class="nav-tab" onclick="switchTab('barang')">Kelola Barang</button>
        <button class="nav-tab" onclick="switchTab('setoran')">Setoran Tunai</button>
    </div>

    <!-- TAB 1: POS SYSTEM -->
    <div id="tab-pos" class="tab-content active">
        <div class="pos-layout">
            <!-- Left: Product Grid -->
            <div>
                <input type="text" id="productSearch" onkeyup="filterProducts()" class="form-input" placeholder="Cari nama barang atau jajanan..." style="margin-bottom: 20px;">
                <div class="product-grid" id="productGrid">
                    @forelse($barangs as $b)
                        <div class="product-card" data-id="{{ $b->id }}" data-name="{{ $b->nama }}" data-price="{{ $b->harga }}" data-stock="{{ $b->stok }}" onclick="addToCart(this)">
                            <div class="p-stock {{ $b->stok < 5 ? 'is-low' : 'is-ok' }}">Sisa: {{ $b->stok }}</div>
                            @if($b->gambar)
                                <img src="{{ $b->gambar }}" alt="{{ $b->nama }}" class="product-img">
                            @else
                                <div class="product-img" style="display:flex;align-items:center;justify-content:center;color:#aaa;font-size:12px;">Tanpa Foto</div>
                            @endif
                            <div class="product-info">
                                <div class="p-title">{{ $b->nama }}</div>
                                <div class="p-price">Rp {{ number_format($b->harga, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <p style="text-align: center; color: #888; grid-column: 1/-1;">Belum ada barang jualan. Silakan tambah di tab Kelola Barang.</p>
                    @endforelse
                </div>
            </div>

            <!-- Right: Cart Sidebar -->
            <div class="cart-sidebar">
                <form action="{{ route('kasir.checkout') }}" method="POST" id="checkoutForm" style="display:flex;flex-direction:column;height:100%;">
                    @csrf
                    <input type="hidden" name="items" id="cartItemsInput">
                    <div class="cart-header">
                        <h3>Pilih Pembeli (Anak)</h3>
                        <select name="anak_binaan_id" class="user-select" required onchange="showSaldo(this)">
                            <option value="">-- Cari NIK / Nama Anak --</option>
                            @foreach(\App\Models\AnakBinaan::all() as $child)
                                <option value="{{ $child->id }}" data-saldo="{{ $child->saldo }}">{{ $child->nama }} - (Saldo: Rp {{ number_format($child->saldo, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="cart-items" id="cartBox">
                        <div id="emptyCartMsg" style="text-align:center;color:#aaa;margin-top:50px;font-size:14px;">Keranjang Kosong.<br>Klik barang di kiri untuk menambah.</div>
                    </div>

                    <div class="cart-footer">
                        <div class="cart-total-row"><span>Total Bayar:</span> <span id="cartTotalDisplay">Rp 0</span></div>
                        <button type="button" class="btn-primary" style="width:100%; padding: 15px; font-size: 16px;" onclick="submitCheckout()">Proses Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 2: MANAJEMEN BARANG -->
    <div id="tab-barang" class="tab-content">
        <div class="sipandi-card">
            <div class="section-header">
                <h3 class="section-title">Inventaris Kantin Koperasi</h3>
                <button class="btn-primary" onclick="document.getElementById('addSarangModal').style.display='block'">+ Tambah Barang</button>
            </div>
            <div class="sipandi-table-wrapper">
                <table class="sipandi-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Barang</th>
                            <th>Harga Jual (Rp)</th>
                            <th>Stok Fisik</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $b)
                        <tr>
                            <td>
                                @if($b->gambar) <img src="{{ $b->gambar }}" style="width:40px;height:40px;object-fit:cover;border-radius:6px;"> @endif
                            </td>
                            <td><strong>{{ $b->nama }}</strong></td>
                            <td style="color:var(--primary); font-weight:700;">{{ number_format($b->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $b->stok < 10 ? 'badge-rejected' : 'badge-approved' }}">{{ $b->stok }} item</span>
                            </td>
                            <td style="white-space: nowrap;">
                                <button type="button"
                                    style="background:var(--primary-light);border:1px solid #bfdbfe;color:var(--primary-hover);padding:4px 10px;border-radius:4px;cursor:pointer;font-size:11px;font-weight:600;margin-right:4px;"
                                    data-url="{{ route('kasir.barang.update', $b->id) }}"
                                    data-nama="{{ $b->nama }}"
                                    data-harga="{{ (int) $b->harga }}"
                                    data-stok="{{ (int) $b->stok }}"
                                    data-gambar="{{ $b->gambar }}"
                                    onclick="openEditBarang(this)">Edit</button>
                                <form action="{{ route('kasir.barang.destroy', $b->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:#fff;border:1px solid var(--danger);color:var(--danger);padding:4px 10px;border-radius:4px;cursor:pointer;font-size:11px;font-weight:600;" onclick="return confirm('Yakin hapus barang ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: SETORAN TUNAI LAMA -->
    <div id="tab-setoran" class="tab-content">
        <div class="sipandi-card" style="max-width: 500px; margin: 0 auto;">
            <div class="section-header"><h3 class="section-title">Rekam Titipan Setor Tunai</h3></div>
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:20px;">Gunakan menu ini jika ada wali yang menitipkan uang fisik ke kasir untuk ditabung (bukan jajan).</p>
            <form action="{{ route('cashier.deposit') }}" method="POST">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label class="form-label">Pilih Anak Binaan</label>
                    <select name="anak_binaan_id" class="form-input" required>
                        <option value="">-- Cari NIK / Nama Anak --</option>
                        @foreach(\App\Models\AnakBinaan::all() as $child)
                            <option value="{{ $child->id }}">{{ $child->nama }} - {{ $child->nik }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 25px;">
                    <label class="form-label">Nominal Uang Tunai Titipan (Rp)</label>
                    <input type="number" name="nominal" class="form-input" placeholder="Cth: 20000" min="1000" required>
                </div>
                <button type="submit" class="btn-primary" style="width:100%;">Terima Titipan Tunai & Ajukan Acc</button>
            </form>
        </div>
    </div>

    <!-- Modal Form Tambah Barang -->
    <div id="addSarangModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: var(--radius-xl); max-width: 400px; width: 100%; margin: 100px auto;">
            <h3 style="margin-bottom: 15px;">Tambah Barang Jualan</h3>
            <form action="{{ route('kasir.barang.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 15px;"><label class="form-label">Nama Barang</label><input type="text" name="nama" class="form-input" required></div>
                <div style="margin-bottom: 15px;"><label class="form-label">Harga Satuan (Rp)</label><input type="number" name="harga" class="form-input" required min="0"></div>
                <div style="margin-bottom: 15px;"><label class="form-label">Stok Fisik</label><input type="number" name="stok" class="form-input" required min="0"></div>
                <div style="margin-bottom: 25px;"><label class="form-label">URL / Path Gambar (Opsional)</label><input type="text" name="gambar" class="form-input" placeholder="https://... atau /images/produk/..."></div>
                <button type="submit" class="btn-primary" style="width: 100%; margin-bottom: 10px;">Simpan ke Kasir</button>
                <button type="button" onclick="document.getElementById('addSarangModal').style.display='none'" class="btn-primary-outline" style="width: 100%; border: none;">Batal</button>
            </form>
        </div>
    </div>

    <!-- Modal Form Edit Barang -->
    <div id="editBarangModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15,23,42,0.5); z-index: 2000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: white; padding: 28px; border-radius: var(--radius-xl); max-width: 420px; width: 100%; border: 1px solid var(--border);">
            <h3 style="margin-bottom: 15px;">Edit Barang &amp; Stok</h3>
            <form id="formEditBarang" method="POST">
                @csrf @method('PUT')
                <div style="margin-bottom: 14px;"><label class="form-label">Nama Barang</label><input type="text" id="editBarangNama" name="nama" class="form-input" required></div>
                <div style="margin-bottom: 14px;"><label class="form-label">Harga Satuan (Rp)</label><input type="number" id="editBarangHarga" name="harga" class="form-input" required min="0"></div>
                <div style="margin-bottom: 14px;"><label class="form-label">Stok Fisik</label><input type="number" id="editBarangStok" name="stok" class="form-input" required min="0"></div>
                <div style="margin-bottom: 22px;"><label class="form-label">URL / Path Gambar (Opsional)</label><input type="text" id="editBarangGambar" name="gambar" class="form-input" placeholder="https://... atau /images/produk/..."></div>
                <button type="submit" class="btn-primary" style="width: 100%; margin-bottom: 8px;">Simpan Perubahan</button>
                <button type="button" onclick="document.getElementById('editBarangModal').style.display='none'" class="btn-primary-outline" style="width: 100%; padding: 10px; border-radius: 8px; cursor: pointer;">Batal</button>
            </form>
        </div>
    </div>

@push('scripts')
<script>
    function openEditBarang(btn) {
        document.getElementById('formEditBarang').action = btn.dataset.url;
        document.getElementById('editBarangNama').value = btn.dataset.nama;
        document.getElementById('editBarangHarga').value = btn.dataset.harga;
        document.getElementById('editBarangStok').value = btn.dataset.stok;
        document.getElementById('editBarangGambar').value = btn.dataset.gambar || '';
        document.getElementById('editBarangModal').style.display = 'flex';
    }
    // Tab Controller
    function switchTab(tabId) {
        document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        event.target.classList.add('active');
        document.getElementById('tab-' + tabId).classList.add('active');
    }

    // Front-End Kasir (Cart Logic)
    let cart = {};

    function addToCart(el) {
        let id = el.dataset.id;
        let name = el.dataset.name;
        let price = parseInt(el.dataset.price);
        let maxStock = parseInt(el.dataset.stock);

        if(maxStock <= 0) { alert('Stok barang kelas '+name+' habis!'); return; }

        if(cart[id]) {
            if(cart[id].qty < maxStock) cart[id].qty++;
            else alert('Maksimal stok yang tersedia hanya '+maxStock);
        } else {
            cart[id] = { id: id, name: name, price: price, qty: 1, max: maxStock };
        }
        renderCart();
    }

    function removeQty(id) { if(cart[id]) { cart[id].qty--; if(cart[id].qty <= 0) delete cart[id]; } renderCart(); }
    function addQty(id) { if(cart[id] && cart[id].qty < cart[id].max) cart[id].qty++; renderCart(); }

    function renderCart() {
        const box = document.getElementById('cartBox');
        let html = '';
        let total = 0;

        if(Object.keys(cart).length === 0) {
            box.innerHTML = '<div style="text-align:center;color:#aaa;margin-top:50px;font-size:14px;">Keranjang Kosong.<br>Klik barang di kiri untuk menambah.</div>';
            document.getElementById('cartTotalDisplay').innerText = 'Rp 0';
            return;
        }

        for (let key in cart) {
            let item = cart[key];
            let sub = item.price * item.qty;
            total += sub;
            html += `
            <div class="cart-item">
                <div>
                    <div class="ci-name">${item.name}</div>
                    <div class="ci-price">Rp ${item.price.toLocaleString('id-ID')} @</div>
                </div>
                <div class="ci-qty-controls">
                    <button type="button" class="qty-btn" onclick="removeQty(${key})">-</button>
                    <span style="font-weight:700;font-size:14px;width:20px;text-align:center;">${item.qty}</span>
                    <button type="button" class="qty-btn" onclick="addQty(${key})">+</button>
                </div>
            </div>`;
        }
        
        box.innerHTML = html;
        document.getElementById('cartTotalDisplay').innerText = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('cartItemsInput').value = JSON.stringify(Object.values(cart));
    }

    function filterProducts() {
        let input = document.getElementById('productSearch').value.toLowerCase();
        let cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            let title = card.dataset.name.toLowerCase();
            card.style.display = title.includes(input) ? "block" : "none";
        });
    }

    function submitCheckout() {
        if(Object.keys(cart).length === 0) { alert('Keranjang belanja masih kosong!'); return; }
        if(!document.querySelector('select[name="anak_binaan_id"]').value) { alert('Mohon pilih Pembeli (Data Anak Binaan) terlebih dahulu!'); return; }
        
        if(confirm('Yakin memproses pembayaran potong saldo ini?')) {
            document.getElementById('checkoutForm').submit();
        }
    }
</script>
@endpush
@endsection
