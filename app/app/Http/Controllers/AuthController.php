<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //login admin
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (!$request->filled('email') || !$request->filled('password')) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email dan password harus diisi.');
        }

        $credentials = $request->only('email', 'password');
        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            if ($user->is_active != 1) {
                return back()->with('error', 'Akun Anda tidak aktif.');
            }
            if ($user->role_id != 1) {
                return back()->with('error', 'Halaman ini khusus admin.');
            }
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Login gagal. Periksa kembali email dan password.');
    }

    //daftar member
    public function registerMember(Request $request)
    {
        $messages = [
            'nama.required' => 'Nama lengkap harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak benar.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'konfirmasi_password.required' => 'Konfirmasi password harus diisi.',
            'konfirmasi_password.same' => 'Password dan konfirmasi tidak cocok.',
        ];

        $request->validate([
            'nama' => 'required|string|max:128',
            'email' => 'required|string|email|max:128|unique:users',
            'password' => 'required|string|min:8',
            'konfirmasi_password' => 'required|same:password',
        ], $messages);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 2,   // 2 = adopter
            'is_active' => 1,
        ]);

        return response()->json(['success' => 'Akun berhasil didaftarkan. Silakan masuk.']);
    }

    //login member
    public function loginMember(Request $request)
    {
        if (!$request->filled('email') || !$request->filled('password')) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email dan password harus diisi.');
        }

        $credentials = $request->only('email', 'password');
        $user = User::where('email', $credentials['email'])->first();

        if ($user) {
            if ($user->is_active != 1) {
                return back()->with('error', 'Akun Anda tidak aktif.');
            }
            if ($user->role_id != 2) {
                return back()->with('error', 'Admin silakan masuk lewat halaman login admin.');
            }
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->route('member.index')->with('success', 'Berhasil masuk.');
            }
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Login gagal. Periksa kembali email dan password.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('member.index')->with('success', 'Anda telah keluar.');
    }
}