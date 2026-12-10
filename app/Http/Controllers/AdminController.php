<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\StatusLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $laporan = Laporan::with(['status', 'kategori', 'jenis'])
            ->when($request->filled('status'), fn ($q) => $q->where('id_status', $request->status))
            ->when($request->filled('q'), fn ($q) => $q->where('judul', 'like', '%'.$request->q.'%'))
            ->latest('tanggal_laporan')
            ->paginate(10)
            ->withQueryString();

        $status = StatusLaporan::withCount('laporan')->orderBy('id_status')->get();

        return view('admin.dashboard', compact('laporan', 'status'));
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['akun', 'status', 'kategori', 'jenis', 'instansi', 'lampiran', 'tanggapan.akun']);
        $status = StatusLaporan::orderBy('id_status')->get();

        return view('admin.show', compact('laporan', 'status'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'id_status' => 'required|exists:status_laporan,id_status',
            'isi_tanggapan' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($request, $laporan, $data) {
            if ((int) $data['id_status'] !== (int) $laporan->id_status) {
                $laporan->update(['id_status' => $data['id_status']]);

                $laporan->riwayatStatus()->create([
                    'id_status' => $data['id_status'],
                    'id_akun' => $request->user()->id_akun,
                    'keterangan' => 'Status diubah oleh admin.',
                    'waktu_perubahan' => now(),
                ]);
            }

            $dobel = !empty($data['isi_tanggapan']) && $laporan->tanggapan()
                ->where('id_akun', $request->user()->id_akun)
                ->where('isi_tanggapan', $data['isi_tanggapan'])
                ->where('tanggal_tanggapan', '>=', now()->subMinutes(5))
                ->exists();

            if (!empty($data['isi_tanggapan']) && !$dobel) {
                $laporan->tanggapan()->create([
                    'id_akun' => $request->user()->id_akun,
                    'isi_tanggapan' => $data['isi_tanggapan'],
                    'tanggal_tanggapan' => now(),
                ]);
            }
        });

        return back()->with('success', 'Laporan diperbarui.');
    }
}
