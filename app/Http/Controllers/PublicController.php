<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

/**
 * PublicController — endpoint publik untuk website landing page
 * Tidak butuh login, hanya tampilkan data yang aman untuk publik
 */
class PublicController extends Controller
{
    /**
     * GET /api/public/siswa
     * Daftar siswa untuk ditampilkan di landing page
     * Hanya field yang aman: nama, kelas, jurusan, status, foto
     */
    public function siswa(Request $request)
    {
        $query = Siswa::query()->where('status', 'Aktif');

        // Filter
        if ($kelas   = $request->input('kelas'))   $query->where('kelas', $kelas);
        if ($jurusan = $request->input('jurusan'))  $query->where('jurusan', $jurusan);
        if ($q       = $request->input('q'))        $query->where('nama', 'like', "%{$q}%");

        // Sort & paginate
        $query->orderBy('nama');
        $siswa = $query->paginate(12);

        // Hanya kembalikan field yang aman untuk publik
        $data = $siswa->getCollection()->map(fn($s) => [
            'id'      => $s->id,
            'nama'    => $s->nama,
            'kelas'   => $s->kelas,
            'jurusan' => $s->jurusan,
            'status'  => $s->status,
            'jenis_kelamin' => $s->jenis_kelamin,
            'foto_url'      => $s->foto
                ? url('storage/' . $s->foto)
                : null,
        ]);

        return response()->json([
            'success' => true,
            'data'    => $data,
            'meta'    => [
                'total'        => $siswa->total(),
                'per_page'     => $siswa->perPage(),
                'current_page' => $siswa->currentPage(),
                'last_page'    => $siswa->lastPage(),
            ],
        ])->header('Access-Control-Allow-Origin', '*');
    }

    /**
     * GET /api/public/stats
     * Statistik ringkasan untuk ditampilkan di landing page
     */
    public function stats()
    {
        return response()->json([
            'success' => true,
            'data'    => Siswa::statistik(),
        ])->header('Access-Control-Allow-Origin', '*');
    }

    /**
     * GET /api/public/kelas
     * Daftar kelas yang tersedia (untuk filter dropdown)
     */
    public function kelas()
    {
        $kelas = Siswa::where('status', 'Aktif')
            ->whereNotNull('kelas')
            ->selectRaw('DISTINCT kelas')
            ->orderBy('kelas')
            ->pluck('kelas');

        return response()->json([
            'success' => true,
            'data'    => $kelas,
        ])->header('Access-Control-Allow-Origin', '*');
    }
}
