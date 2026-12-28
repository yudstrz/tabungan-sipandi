<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\AnakBinaan;
use App\Models\Pembelian;
use App\Models\DetailPembelian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    // --- MANAJEMEN BARANG ---
    public function storeBarang(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|string|max:500',
        ]);

        Barang::create($request->only(['nama', 'harga', 'stok', 'gambar']));
        return redirect()->back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function updateBarang(Request $request, Barang $barang)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|string|max:500',
        ]);

        $barang->update($request->only(['nama', 'harga', 'stok', 'gambar']));
        return redirect()->back()->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroyBarang(Barang $barang)
    {
        $barang->delete();
        return redirect()->back()->with('success', 'Barang berhasil dihapus.');
    }

    // --- TRANSAKSI KASIR (CHECKOUT) ---
    public function checkout(Request $request)
    {
        $request->validate([
            'anak_binaan_id' => 'required|exists:anak_binaan,id',
            'items' => 'required|json' // Expecting JSON string [{'id': 1, 'qty': 2}, ...]
        ]);

        $items = json_decode($request->items, true);
        if (empty($items)) {
            return redirect()->back()->withErrors(['PosError' => 'Keranjang kosong.']);
        }

        try {
            return DB::transaction(function () use ($request, $items) {
                $anak = AnakBinaan::findOrFail($request->anak_binaan_id);
                $totalHarga = 0;
                $details = [];

                // Hitung dan validasi stok & saldo
                foreach ($items as $item) {
                    $barang = Barang::findOrFail($item['id']);
                    if ($barang->stok < $item['qty']) {
                        throw new \Exception("Stok {$barang->nama} tidak mencukupi.");
                    }
                    
                    $subtotal = $barang->harga * $item['qty'];
                    $totalHarga += $subtotal;

                    $details[] = [
                        'barang_id' => $barang->id,
                        'qty' => $item['qty'],
                        'harga_satuan' => $barang->harga,
                        'subtotal' => $subtotal,
                        'barang_model' => $barang // Object untuk dikurangi nanti
                    ];
                }

                if ($anak->saldo < $totalHarga) {
                    throw new \Exception("Saldo {$anak->nama} tidak mencukupi. (Saldo: Rp " . number_format($anak->saldo, 0, ',', '.') . ")");
                }

                // Potong Saldo
                $anak->saldo -= $totalHarga;
                $anak->save();

                // Potong Stok
                foreach ($details as $detail) {
                    $b = $detail['barang_model'];
                    $b->stok -= $detail['qty'];
                    $b->save();
                }

                // Catat Pembelian
                $pembelian = Pembelian::create([
                    'anak_binaan_id' => $anak->id,
                    'user_id' => Auth::id(), // Kasir
                    'total_harga' => $totalHarga,
                ]);

                // Catat Detail Pembelian
                foreach ($details as $detail) {
                    DetailPembelian::create([
                        'pembelian_id' => $pembelian->id,
                        'barang_id' => $detail['barang_id'],
                        'jumlah' => $detail['qty'],
                        'harga_satuan' => $detail['harga_satuan'],
                        'subtotal' => $detail['subtotal'],
                    ]);
                }

                return redirect()->back()->with('success', 'Pembayaran berhasil. Saldo ' . $anak->nama . ' telah dipotong sebesar Rp ' . number_format($totalHarga, 0, ',', '.'));
            });
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['PosError' => $e->getMessage()]);
        }
    }
}
