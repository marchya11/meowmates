<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    private function pesan()
    {
        return [
            'required' => 'Kolom :attribute harus diisi.',
            'email.email' => 'Format email tidak benar.',
            'email.unique' => 'Email sudah terdaftar.',
            'image.image' => 'Foto harus berupa file gambar.',
            'image.max' => 'Ukuran foto maksimal 1 MB.',
        ];
    }

    // ===== DAFTAR =====
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.user.index', compact('users'));
    }

    // ===== TAMBAH =====
    public function create()
    {
        $user = new User();
        return view('admin.user.create', compact('user'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:128',
            'email' => 'required|email|max:128|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'role_id' => 'required|in:1,2',
            'is_active' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
        ], $this->pesan());

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('profil-pic', 'public');
        } else {
            $data['image'] = 'profil-pic/default.jpg';
        }

        // Password awal semua user baru: "password"
        $data['password'] = Hash::make('password');

        User::create($data);

        return redirect()->route('admin.master.user.index')
            ->with('success', 'User berhasil ditambahkan. Password awal: password');
    }

    // ===== DETAIL =====
    public function show(User $user)
    {
        return view('admin.user.show', compact('user'));
    }

    // ===== UBAH =====
    public function edit(User $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:128',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'role_id' => 'required|in:1,2',
            'is_active' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
        ], $this->pesan());

        // Admin tidak boleh mengubah role dan status akunnya sendiri
        if ($user->id == Auth::id()) {
            $data['role_id'] = $user->role_id;
            $data['is_active'] = $user->is_active;
        }

        // Jika ada foto baru: hapus foto lama (kecuali default), simpan yang baru
        if ($request->hasFile('image')) {
            if ($user->image && $user->image != 'profil-pic/default.jpg') {
                Storage::disk('public')->delete($user->image);
            }
            $data['image'] = $request->file('image')->store('profil-pic', 'public');
        }

        $user->update($data);

        return redirect()->route('admin.master.user.index')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    // ===== HAPUS =====
    public function destroy(User $user)
    {
        if ($user->id == Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        if ($user->image && $user->image != 'profil-pic/default.jpg') {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();

        return redirect()->route('admin.master.user.index')
            ->with('success', 'User berhasil dihapus.');
    }

    // ===== RESET PASSWORD =====
    public function resetPassword(User $user)
    {
        $user->update(['password' => Hash::make('password')]);

        return redirect()->route('admin.master.user.index')
            ->with('success', 'Password ' . $user->nama . ' berhasil direset menjadi: password');
    }
}