<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:pegawai,admin'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'role.required' => 'Silakan pilih jenis akun.',
        ]);

        $kolom = str_contains($data['username'], '@')
            ? 'email'
            : 'username';

        $credentials = [
            $kolom => $data['username'],
            'password' => $data['password'],
            'role' => $data['role'],
        ];

        if (Auth::attempt($credentials, $request->boolean('ingat'))) {

            $request->session()->regenerate();

            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('beranda');
        }

        return back()
            ->withErrors([
                'username' => 'Username, password, atau jenis akun tidak sesuai.'
            ])
            ->onlyInput('username', 'role');
    }

    public function keluar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('beranda')
            ->with('status', 'Anda telah keluar dari sistem.');
    }
}
