<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = Notifikasi::where('id_user', Auth::id())
            ->latest()
            ->take(100)
            ->get();

        $view = Auth::user()->role_id == 1 ? 'admin.notifikasi.index' : 'member.notifikasi.index';

        return view($view, compact('notifikasi'));
    }

    public function baca(Notifikasi $notifikasi)
    {
        abort_if($notifikasi->id_user != Auth::id(), 403);

        if (!$notifikasi->dibaca_at) {
            $notifikasi->update(['dibaca_at' => now()]);
        }

        return $notifikasi->tautan
            ? redirect($notifikasi->tautan)
            : back();
    }

    public function bacaSemua()
    {
        Notifikasi::where('id_user', Auth::id())
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
