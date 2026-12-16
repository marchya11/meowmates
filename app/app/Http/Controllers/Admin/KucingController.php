<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kucing;
use Illuminate\Http\Request;

class KucingController extends Controller
{
    private function aturan()
    {
        return [
            'nama' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'usia' => 'required|string|max:30',
            'warna_bulu' => 'required|string|max:50',
            'lokasi' => 'required|string|max:100',
            'kesehatan' => 'required|string|max:150',
            'karakter' => 'required|string|max:150',
            'cerita' => 'required|string',
            'status' => 'required|in:siap,diadopsi',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ];
    }

    private function pesan()
    {
        return [
            'required' => 'Kolom :attribute harus diisi.',
            'foto.image' => 'Foto harus berupa file gambar.',
            'foto.mimes' => 'Foto harus berformat jpeg, jpg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }

    //simpan foto ke public/img/kucing, kembaliin nama filenya
    private function simpanFoto($file)
    {
        $nama = uniqid() . '.' . $file->extension();
        $file->move(public_path('img/kucing'), $nama);
        return $nama;
    }

    //hapus foto dari folder
    private function hapusFoto($nama)
    {
        $path = public_path('img/kucing/' . $nama);
        if ($nama && file_exists($path)) {
            unlink($path);
        }
    }

    //daftar
    public function index()
    {
        $kucing = Kucing::latest()->get();
        return view('admin.kucing.index', compact('kucing'));
    }

    //tambah
    public function create()
    {
        $kucing = new Kucing();
        return view('admin.kucing.create', compact('kucing'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        }

        Kucing::create($data);

        return redirect()->route('admin.master.kucing.index')
            ->with('success', 'Kucing berhasil ditambahkan.');
    }

    //detail
    public function show(Kucing $kucing)
    {
        return view('admin.kucing.show', compact('kucing'));
    }

    //ubah
    public function edit(Kucing $kucing)
    {
        return view('admin.kucing.edit', compact('kucing'));
    }

    public function update(Request $request, Kucing $kucing)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        // Jika ada foto baru: hapus foto lama, simpan yang baru
        if ($request->hasFile('foto')) {
            $this->hapusFoto($kucing->foto);
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        }

        $kucing->update($data);

        return redirect()->route('admin.master.kucing.index')
            ->with('success', 'Data kucing berhasil diperbarui.');
    }

    //hapus
    public function destroy(Kucing $kucing)
    {
        $this->hapusFoto($kucing->foto);
        $kucing->delete();

        return redirect()->route('admin.master.kucing.index')
            ->with('success', 'Kucing berhasil dihapus.');
    }
}