<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Kucing;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PengajuanController extends Controller
{
    private $statusAktif = ['menunggu', 'ditinjau', 'disetujui', 'serah_terima'];

    private function cekBolehAjukan(Kucing $kucing)
    {
        if ($kucing->status != 'siap') {
            return 'Kucing ini sudah tidak tersedia untuk diadopsi.';
        }

        if ($kucing->dalamPemeriksaan()) {
            return 'Kucing ini sedang dalam pemeriksaan, belum bisa diadopsi. Silakan cek lagi nanti.';
        }

        $sudahMengajukan = Pengajuan::where('id_user', Auth::id())
            ->where('id_kucing', $kucing->id)
            ->whereIn('status', $this->statusAktif)
            ->exists();
        if ($sudahMengajukan) {
            return 'Kamu sudah mengajukan adopsi untuk kucing ini.';
        }

        $jumlahAktif = Pengajuan::where('id_user', Auth::id())
            ->whereIn('status', $this->statusAktif)
            ->count();
        if ($jumlahAktif >= 2) {
            return 'Pengajuan aktifmu sudah 2. Tunggu prosesnya selesai atau batalkan salah satu.';
        }

        return null;
    }

    public function create(Kucing $kucing)
    {
        $error = $this->cekBolehAjukan($kucing);
        if ($error) {
            return redirect()->route('member.index')->with('error', $error);
        }

        return view('member.pengajuan.create', compact('kucing'));
    }

    public function store(Request $request)
    {
        $messages = [
            'no_hp.required' => 'No. HP harus diisi.',
            'alamat.required' => 'Alamat harus diisi.',
            'jenis_tempat.required' => 'Jenis tempat tinggal harus dipilih.',
            'jenis_tempat.in' => 'Pilihan tempat tinggal tidak valid.',
            'pengalaman.required' => 'Pengalaman memelihara kucing harus dipilih.',
            'pengalaman.in' => 'Pilihan pengalaman tidak valid.',
            'alasan.required' => 'Alasan mengadopsi harus diisi.',
            'alasan.min' => 'Alasan mengadopsi minimal 20 karakter.',
            'foto_rumah.required' => 'Foto kondisi rumah wajib diunggah.',
            'foto_rumah.image' => 'File harus berupa gambar.',
            'foto_rumah.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto_rumah.max' => 'Ukuran foto maksimal 5 MB.',
            'setuju.accepted' => 'Kamu harus menyetujui persyaratan adopsi.',
        ];

        $request->validate([
            'id_kucing' => 'required|exists:kucing,id',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'jenis_tempat' => 'required|in:Rumah,Apartemen,Kos atau kontrakan',
            'pengalaman' => 'required|in:Pernah,Belum pernah',
            'alasan' => 'required|string|min:20',
            'foto_rumah' => 'required|image|mimes:jpeg,jpg,png|max:5120',
            'setuju' => 'accepted',
        ], $messages);

        $kucing = Kucing::findOrFail($request->id_kucing);

        $error = $this->cekBolehAjukan($kucing);
        if ($error) {
            return redirect()->route('member.index')->with('error', $error);
        }

        $file = $request->file('foto_rumah');
        $namaFoto = uniqid() . '.' . $file->extension();
        $file->move(public_path('img/rumah'), $namaFoto);

        $urut = Pengajuan::whereDate('created_at', today())->count() + 1;
        do {
            $kode = 'AD' . now()->format('ymd') . str_pad($urut, 3, '0', STR_PAD_LEFT);
            $urut++;
        } while (Pengajuan::where('kode', $kode)->exists());

        $pengajuanBaru = Pengajuan::create([
            'kode' => $kode,
            'id_user' => Auth::id(),
            'id_kucing' => $kucing->id,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'jenis_tempat' => $request->jenis_tempat,
            'pengalaman' => $request->pengalaman,
            'alasan' => $request->alasan,
            'foto_rumah' => $namaFoto,
            'status' => 'menunggu',
        ]);

        Notifikasi::kirimKeAdmin(
            'Pengajuan adopsi baru',
            Auth::user()->nama . ' mengajukan adopsi ' . $kucing->nama . ' (' . $kode . ').',
            route('admin.pengajuan.show', $pengajuanBaru->id)
        );

        return redirect()->route('member.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim. Kode pengajuanmu: ' . $kode);
    }

    public function index()
    {
        $pengajuan = Pengajuan::with('kucing')
            ->where('id_user', Auth::id())
            ->latest()
            ->get();

        return view('member.pengajuan.index', compact('pengajuan'));
    }

    public function show(Pengajuan $pengajuan)
    {
        abort_if($pengajuan->id_user != Auth::id(), 403);

        $pengajuan->load(['kucing', 'kabar']);

        return view('member.pengajuan.show', compact('pengajuan'));
    }

    public function batal(Pengajuan $pengajuan)
    {
        abort_if($pengajuan->id_user != Auth::id(), 403);

        if ($pengajuan->status != 'menunggu') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak bisa dibatalkan.');
        }

        $pengajuan->update(['status' => 'dibatalkan']);

        return redirect()->route('member.pengajuan.index')
            ->with('success', 'Pengajuan ' . $pengajuan->kode . ' berhasil dibatalkan.');
    }

    public function mintaBatal(Request $request, Pengajuan $pengajuan)
    {
        abort_if($pengajuan->id_user != Auth::id(), 403);

        if (!$pengajuan->bisaDibatalkanSetelahDisetujui()) {
            return back()->with('error', 'Permintaan pembatalan hanya untuk adopsi yang sudah disetujui.');
        }

        if ($pengajuan->adaPermintaanBatal()) {
            return back()->with('error', 'Permintaan pembatalanmu sudah dikirim dan sedang menunggu admin.');
        }

        $request->validate([
            'alasan_batal' => 'required|string|min:10|max:1000',
        ], [
            'alasan_batal.required' => 'Alasan pembatalan harus diisi.',
            'alasan_batal.min' => 'Alasan pembatalan minimal 10 karakter.',
        ]);

        $pengajuan->update([
            'alasan_batal' => $request->alasan_batal,
            'batal_oleh' => 'adopter',
            'batal_diminta_at' => now(),
        ]);

        Notifikasi::kirimKeAdmin(
            'Permintaan pembatalan adopsi',
            Auth::user()->nama . ' meminta membatalkan adopsi ' . ($pengajuan->kucing->nama ?? '') . ' (' . $pengajuan->kode . ').',
            route('admin.pengajuan.show', $pengajuan->id)
        );

        return redirect()->route('member.pengajuan.show', $pengajuan->id)
            ->with('success', 'Permintaan pembatalan dikirim. Admin akan memeriksanya.');
    }

    public function bukti(Pengajuan $pengajuan)
    {
        abort_if($pengajuan->id_user != Auth::id(), 403);

        if (!$pengajuan->bolehCetakBukti()) {
            return back()->with('error', 'Bukti adopsi tersedia setelah status menunggu serah terima.');
        }

        $pengajuan->load(['kucing', 'user']);

        $pdf = Pdf::loadView('pdf.bukti_adopsi', compact('pengajuan'));
        return $pdf->stream('bukti-adopsi-' . $pengajuan->kode . '.pdf');
    }
}