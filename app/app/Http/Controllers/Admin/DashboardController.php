<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KabarKucing;
use App\Models\Kucing;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiap = Kucing::where('status', 'siap')->count();
        $totalDiadopsi = Kucing::where('status', 'diadopsi')->count();
        $totalAdopter = User::where('role_id', 2)->count();
        $kucingTerbaru = Kucing::latest()->take(5)->get();

        $totalPemeriksaan = Kucing::where('kondisi', 'pemeriksaan')->count();
        $totalSerahTerima = Pengajuan::where('status', 'serah_terima')->count();
        $kabarBelumDibalas = KabarKucing::whereNull('balasan_admin')->count();

        return view('admin.dashboard', compact(
            'totalSiap', 'totalDiadopsi', 'totalAdopter', 'kucingTerbaru',
            'totalPemeriksaan', 'totalSerahTerima', 'kabarBelumDibalas'
        ));
    }

    public function tampilProfil()
    {
        return view('admin.profil');
    }

    public function updateProfil(Request $request)
    {
        $messages = [
            'nama.required' => 'Nama lengkap harus diisi.',
            'image.image' => 'Foto harus berupa file gambar.',
            'image.max' => 'Ukuran foto maksimal 1 MB.',
        ];

        $request->validate([
            'nama' => 'required|string|max:128',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
        ], $messages);

        $data = $request->only(['nama', 'alamat', 'no_hp']);

        if ($request->hasFile('image')) {
            $fotoLama = Auth::user()->image;
            if ($fotoLama && $fotoLama != 'profil-pic/default.jpg') {
                Storage::disk('public')->delete($fotoLama);
            }
            $data['image'] = $request->file('image')->store('profil-pic', 'public');
        }

        User::where('id', Auth::id())->update($data);

        return redirect()->route('admin.profil')->with('success', 'Profilmu berhasil diperbarui.');
    }

    public function tampilGantiPassword()
    {
        return view('admin.ganti_password');
    }

    public function updateGantiPassword(Request $request)
    {
        $messages = [
            'password_saat_ini.required' => 'Password saat ini harus diisi.',
            'password_baru.required' => 'Password baru harus diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'konfirmasi_password.required' => 'Konfirmasi password harus diisi.',
            'konfirmasi_password.same' => 'Password dan konfirmasi tidak cocok.',
        ];

        $request->validate([
            'password_saat_ini' => 'required|string',
            'password_baru' => 'required|string|min:8',
            'konfirmasi_password' => 'required|same:password_baru',
        ], $messages);

        if (!Hash::check($request->password_saat_ini, Auth::user()->password)) {
            return back()->with('error', 'Gagal, password saat ini salah.');
        }

        User::where('id', Auth::id())->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('admin.ganti-password')->with('success', 'Password berhasil diperbarui.');
    }
}