<?php

namespace App\Http\Controllers;

use App\Http\Requests\Akun\DaftarRequest;
use App\Http\Requests\Akun\MasukRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** FITUR 5: akun pengunjung untuk website (login admin tetap terpisah di /admin/login). */
class AkunController extends Controller
{
    public function masuk(Request $request)
    {
        return $this->sudahMasuk($request) ?? view('akun.masuk');
    }

    public function prosesMasuk(MasukRequest $request)
    {
        $credentials = $request->validated();
        $user = User::query()->where('email', strtolower($credentials['email']))->first();

        // Akun pengelola punya halaman masuk sendiri.
        if ($user?->isAdmin()) {
            return back()->onlyInput('email')->withErrors(['email' => 'Ini akun pengelola. Silakan masuk lewat halaman Masuk Pengelola.']);
        }
        if (! Auth::attempt(['email' => strtolower($credentials['email']), 'password' => $credentials['password'], 'role' => 'customer'], $request->boolean('remember'))) {
            return back()->onlyInput('email')->withErrors(['email' => 'Email atau kata sandi salah.']);
        }
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('toast', 'Selamat datang, '.Auth::user()->name.'!');
    }

    public function daftar(Request $request)
    {
        return $this->sudahMasuk($request) ?? view('akun.daftar');
    }

    public function prosesDaftar(DaftarRequest $request)
    {
        $user = User::create($request->akun());
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('toast', 'Akun berhasil dibuat. Selamat datang, '.$user->name.'!');
    }

    public function keluar(Request $request)
    {
        $admin = $request->user()?->isAdmin();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($admin ? 'admin.login' : 'home')->with('toast', 'Kamu sudah keluar.');
    }

    public function saya(Request $request)
    {
        $user = $request->user();

        // Riwayat hanya tampil bila fitur tiket/keluhan terpasang dan tabelnya punya kolom user_id.
        return view('akun.saya', [
            'user' => $user,
            'orders' => $this->milik('App\\Models\\TicketOrder', $user),
            'complaints' => $this->milik('App\\Models\\Complaint', $user),
        ]);
    }

    /** Pengunjung yang sudah masuk diarahkan ke halaman akunnya; admin ke dashboard. */
    private function sudahMasuk(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return null;
        }

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'akun.saya');
    }

    private function milik(string $model, User $user)
    {
        if (! class_exists($model) || ! \Illuminate\Support\Facades\Schema::hasColumn((new $model)->getTable(), 'user_id')) {
            return null;
        }

        return $model::query()->where('user_id', $user->id)->latest()->take(10)->get();
    }
}
