<?php

namespace App\Http\Controllers;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DemoController extends Controller
{
    public function index()
    {
        return view('demo');
    }

    public function loginAs(Request $request, string $role)
    {
        $emailMap = [
            'admin' => 'admin@sipandi.com',
            'kasir' => 'kasir@sipandi.com',
            'ortu' => 'ortu@sipandi.com',
            'orang_tua' => 'ortu@sipandi.com',
        ];

        if (!isset($emailMap[$role])) {
            return redirect()->route('demo.index')->withErrors(['demo' => 'Peran demo tidak valid.']);
        }

        if (!Schema::hasTable('users')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        $user = User::where('email', $emailMap[$role])->first();
        if (!$user) {
            (new UserSeeder())->run();
            $user = User::where('email', $emailMap[$role])->first();
        }

        if (!$user) {
            return redirect()->route('login')->withErrors(['email' => 'Akun demo belum tersedia.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect()->route('admin.portal')->with('success', 'Masuk ke Demo sebagai Admin Pusat.'),
            'kasir' => redirect()->route('cashier.portal')->with('success', 'Masuk ke Demo sebagai Kasir Koperasi (POS).'),
            default => redirect()->route('parent.portal')->with('success', 'Masuk ke Demo sebagai Orang Tua / Wali.'),
        };
    }
}
