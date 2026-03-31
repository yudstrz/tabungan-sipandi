<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:16',
            'email' => 'required|string|email|max:255|unique:user',
            'alamat' => 'required|string|max:255',
            'bukti' => 'required|file|max:2048',
        ]);

        $bukti = $request->file('bukti')->getContent();

        User::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'bukti' => $bukti,
        ]);

        return redirect()->back()->with('success', 'Registration successful!');
    }
    public function index()
    {
        $users = User::all();
        return view('members', compact('users'));
    }

    public function showBukti(User $user)
    {
        return response($user->bukti)->header('Content-Type', 'image/jpeg');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:16',
            'email' => 'required|string|email|max:255|unique:user,email,' . $user->id,
            'alamat' => 'required|string|max:255',
        ]);

        $user->update([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'email' => $request->email,
            'alamat' => $request->alamat,
        ]);

        return redirect()->back()->with('success', 'Data nasabah berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Data nasabah berhasil dihapus!');
    }
}
