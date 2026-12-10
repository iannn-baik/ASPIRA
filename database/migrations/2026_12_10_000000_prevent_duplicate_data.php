<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Gabungkan data instansi yang sudah terlanjur dobel (simpan id terkecil).
        $dupes = DB::table('instansi_tujuan')
            ->select('nama_instansi', DB::raw('MIN(id_instansi) as keep_id'))
            ->groupBy('nama_instansi')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($dupes as $d) {
            $extra = DB::table('instansi_tujuan')
                ->where('nama_instansi', $d->nama_instansi)
                ->where('id_instansi', '!=', $d->keep_id)
                ->pluck('id_instansi');

            DB::table('laporan')->whereIn('id_instansi', $extra)->update(['id_instansi' => $d->keep_id]);
            DB::table('instansi_tujuan')->whereIn('id_instansi', $extra)->delete();
        }

        // 2. Cegah dobel di masa depan.
        Schema::table('instansi_tujuan', function (Blueprint $table) {
            $table->unique('nama_instansi');
        });
    }

    public function down(): void
    {
        Schema::table('instansi_tujuan', function (Blueprint $table) {
            $table->dropUnique(['nama_instansi']);
        });
    }
};
