<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\StatusLaporan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /** Ringkasan dan daftar laporan milik akun yang sedang login. */
    public function dashboard(Request $request)
    {
        $idAkun = $request->user()->id_akun;

        $status = StatusLaporan::withCount([
            'laporan as laporan_count' => fn ($q) => $q->where('id_akun', $idAkun),
        ])->orderBy('id_status')->get();

        $total = $status->sum('laporan_count');

        $laporan = Laporan::with(['status', 'jenis', 'kategori'])
            ->where('id_akun', $idAkun)
            ->latest('tanggal_laporan')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.dashboard', compact('status', 'total', 'laporan'));
    }

    /** Profil dari akun yang sedang login. */
    public function profil(Request $request)
    {
        return view('mahasiswa.profil', ['akun' => $request->user()]);
    }
}
