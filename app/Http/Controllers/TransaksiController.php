<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AnakBinaan;
use App\Models\Transaksi;
use App\Models\Pembelian;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // Portal Orang Tua
    public function parentPortal(Request $request)
    {
        $user = Auth::user();
        $children = $user->children()->orderBy('nama')->get();

        $activeChildId = $request->query('anak_id');
        $activeChild = $activeChildId
            ? $children->firstWhere('id', (int) $activeChildId)
            : $children->first();

        if (!$activeChild) {
            $activeChild = $children->first();
        }

        $myTransactions = $activeChild
            ? Transaksi::where('anak_binaan_id', $activeChild->id)->with('user')->latest()->get()
            : collect();

        $purchases = $activeChild
            ? Pembelian::where('anak_binaan_id', $activeChild->id)->with(['details.barang', 'anakBinaan', 'kasir'])->latest()->get()
            : collect();

        return view('parent_portal', compact('children', 'activeChild', 'myTransactions', 'purchases', 'user'));
    }

    public function storeParent(Request $request)
    {
        $request->validate([
            'anak_binaan_id' => 'required|exists:anak_binaan,id',
            'nominal' => 'required|numeric|min:1000',
            'metode' => 'required|in:transfer,tunai',
            'bukti' => 'required|file|image|max:2048', // Bukti selalu wajib
        ]);

        $bukti = $request->file('bukti')->getContent();

        Transaksi::create([
            'user_id' => Auth::id(),
            'anak_binaan_id' => $request->anak_binaan_id,
            'nominal' => $request->nominal,
            'metode' => $request->metode,
            'bukti' => $bukti,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Setoran berhasil dikirim. Menunggu persetujuan Admin (Acc).');
    }

    public function attachChild(Request $request)
    {
        $request->validate([
            'nik_anak' => 'required|string|exists:anak_binaan,nik',
        ], [
            'nik_anak.exists' => 'NIK Anak tidak ditemukan.',
        ]);

        $user = Auth::user();
        $anak = AnakBinaan::where('nik', $request->nik_anak)->first();

        if ($user->children->contains($anak->id)) {
            return redirect()->back()->withErrors(['nik_anak' => 'Anak ini sudah terhubung dengan akun Anda.']);
        }

        $user->children()->attach($anak->id);

        return redirect()->back()->with('success', "Berhasil menghubungkan akun dengan {$anak->nama}.");
    }

    // Portal Kasir
    public function cashierPortal(Request $request)
    {
        $query = $request->input('search');
        $children = [];
        if ($query) {
            $children = AnakBinaan::where('nama', 'LIKE', "%{$query}%")
                ->orWhere('nik', 'LIKE', "%{$query}%")
                ->get();
        }

        $barangs = Barang::all();

        return view('cashier_portal', compact('children', 'barangs'));
    }

    public function storeCashier(Request $request)
    {
        $request->validate([
            'anak_binaan_id' => 'required|exists:anak_binaan,id',
            'nominal' => 'required|numeric|min:1000',
        ]);

        Transaksi::create([
            'user_id' => Auth::id(),
            'anak_binaan_id' => $request->anak_binaan_id,
            'nominal' => $request->nominal,
            'metode' => 'tunai',
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Setoran tunai berhasil dicatat. Menunggu persetujuan Admin.');
    }

    // Portal Admin
    public function adminPortal()
    {
        $pending = Transaksi::where('status', 'pending')->with(['user', 'anakBinaan'])->latest()->get();
        $history = Transaksi::where('status', '!=', 'pending')->with(['user', 'anakBinaan'])->latest()->limit(100)->get();

        // POS Data dengan detail barang
        $posTransactions = Pembelian::with(['anakBinaan', 'kasir', 'details.barang'])->latest()->limit(100)->get();

        // Daftar Anak Binaan lengkap
        $anakList = AnakBinaan::orderBy('nama')->get();

        // Rekening Bank Bersama (Total Uang Real)
        $totalBankBersama = $anakList->sum('saldo');

        return view('admin_portal', compact('pending', 'history', 'posTransactions', 'anakList', 'totalBankBersama'));
    }

    public function approve(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            $transaksi->update(['status' => 'approved']);
            
            $anak = $transaksi->anakBinaan;
            $anak->increment('saldo', $transaksi->nominal);
        });

        return redirect()->back()->with('success', "Transaksi berhasil di-Acc! Saldo {$transaksi->anakBinaan->nama} telah bertambah.");
    }

    public function reject(Transaksi $transaksi)
    {
        $transaksi->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Transaksi telah ditolak.');
    }
}
