<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AnakBinaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectUserByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'email' => 'required|string|email|max:255|unique:users',
            'alamat' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
            'bukti' => 'required|file|image|max:2048',
            'nik_anak' => 'required|string|exists:anak_binaan,nik',
        ], [
            'nik_anak.exists' => 'NIK Anak tidak ditemukan. Pastikan Anak sudah terdata oleh Admin/Kasir sebelum mendaftar.',
        ]);

        return DB::transaction(function () use ($request) {
            $bukti = $request->file('bukti')->getContent();
            $anak = AnakBinaan::where('nik', $request->nik_anak)->first();

            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'orang_tua',
                'nik' => $request->nik,
                'alamat' => $request->alamat,
                'bukti' => $bukti,
            ]);

            // Hubungkan dengan anak
            $user->children()->attach($anak->id);

            Auth::login($user);

            return redirect()->route('parent.portal')->with('success', 'Pendaftaran berhasil dan akun Anda telah terhubung dengan ' . $anak->nama);
        });
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    protected function redirectUserByRole($user)
    {
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.portal');
            case 'kasir':
                return redirect()->route('cashier.portal');
            default:
                return redirect()->route('parent.portal');
        }
    }
}
