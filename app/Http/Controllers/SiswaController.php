<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiswaRequest;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    /**
     * Middleware: semua route butuh login.
     * Hanya admin/superadmin boleh create, update, delete, import.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                // Viewer hanya bisa melihat, tidak bisa edit
                if (!in_array($request->route()->getActionMethod(), ['index', 'show', 'export'])) {
                    abort(403, 'Anda tidak memiliki akses untuk melakukan tindakan ini.');
                }
            }
            return $next($request);
        })->except(['index', 'show', 'export']);
    }

    // ─────────────────────────────────────────
    // INDEX — Daftar siswa dengan filter & paginasi
    // ─────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Siswa::query()->latest('updated_at');

        // Pencarian
        if ($q = $request->input('q')) {
            $query->cari($q);
        }

        // Filter
        if ($kelas   = $request->input('kelas'))   $query->where('kelas', $kelas);
        if ($jk      = $request->input('jk'))       $query->where('jenis_kelamin', $jk);
        if ($status  = $request->input('status'))   $query->where('status', $status);
        if ($jurusan = $request->input('jurusan'))  $query->where('jurusan', $jurusan);
        if ($tahun   = $request->input('tahun'))    $query->where('tahun_masuk', $tahun);

        // Sorting
        $sortable = ['nama','nisn','kelas','tahun_masuk','status','created_at'];
        $sort = in_array($request->input('sort'), $sortable) ? $request->input('sort') : 'nama';
        $dir  = $request->input('dir') === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sort, $dir);

        // Paginasi — pertahankan query string di URL
        $siswa = $query->paginate($request->input('per_page', 25))->withQueryString();

        // Data untuk view
        $stats   = Siswa::statistik();
        $kelasList = collect(Siswa::opsiKelas())->flatten()->toArray();
        $tahunList = Siswa::selectRaw('DISTINCT tahun_masuk')
                        ->whereNotNull('tahun_masuk')
                        ->orderByDesc('tahun_masuk')
                        ->pluck('tahun_masuk');

        return view('siswa.index', compact('siswa', 'stats', 'kelasList', 'tahunList'));
    }

    // ─────────────────────────────────────────
    // CREATE — Form tambah siswa baru
    // ─────────────────────────────────────────
    public function create()
    {
        $opsiKelas = Siswa::opsiKelas();
        return view('siswa.create', compact('opsiKelas'));
    }

    // ─────────────────────────────────────────
    // STORE — Simpan siswa baru ke database
    // ─────────────────────────────────────────
    public function store(SiswaRequest $request)
    {
        $data = $request->validated();

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }

        $siswa = Siswa::create($data);

        return redirect()
            ->route('siswa.show', $siswa)
            ->with('success', "Data siswa \"{$siswa->nama}\" berhasil ditambahkan.");
    }

    // ─────────────────────────────────────────
    // SHOW — Detail satu siswa
    // ─────────────────────────────────────────
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    // ─────────────────────────────────────────
    // EDIT — Form edit siswa
    // ─────────────────────────────────────────
    public function edit(Siswa $siswa)
    {
        $opsiKelas = Siswa::opsiKelas();
        return view('siswa.edit', compact('siswa', 'opsiKelas'));
    }

    // ─────────────────────────────────────────
    // UPDATE — Simpan perubahan data siswa
    // ─────────────────────────────────────────
    public function update(SiswaRequest $request, Siswa $siswa)
    {
        $data = $request->validated();

        // Upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($siswa->foto) Storage::disk('public')->delete($siswa->foto);
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }

        // Hapus foto (jika user klik "Hapus Foto")
        if ($request->boolean('hapus_foto') && $siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
            $data['foto'] = null;
        }

        $siswa->update($data);

        return redirect()
            ->route('siswa.show', $siswa)
            ->with('success', "Data \"{$siswa->nama}\" berhasil diperbarui.");
    }

    // ─────────────────────────────────────────
    // DESTROY — Hapus siswa
    // ─────────────────────────────────────────
    public function destroy(Siswa $siswa)
    {
        $nama = $siswa->nama;

        // Hapus foto jika ada
        if ($siswa->foto) Storage::disk('public')->delete($siswa->foto);

        $siswa->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', "Data siswa \"{$nama}\" berhasil dihapus.");
    }

    // ─────────────────────────────────────────
    // EXPORT — Download semua data sebagai CSV
    // ─────────────────────────────────────────
    public function export()
    {
        $siswa = Siswa::orderBy('nama')->get();
        $filename = 'siswa_smansa_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($siswa) {
            $out = fopen('php://output', 'w');
            // BOM untuk Excel agar karakter Indonesia terbaca benar
            fputs($out, "\xEF\xBB\xBF");
            // Header kolom
            fputcsv($out, [
                'ID','NISN','NIS','Nama','JK','Kota Lahir','Tgl Lahir',
                'Agama','Kelas','Jurusan','Tahun Masuk','Status',
                'HP','Email','Alamat','Nama Ayah','Nama Ibu','Nama Wali',
                'HP Ortu','Pekerjaan Ortu','Catatan',
                'Dibuat','Diperbarui',
            ]);
            // Data
            foreach ($siswa as $s) {
                fputcsv($out, [
                    $s->id, $s->nisn, $s->nis, $s->nama, $s->jenis_kelamin,
                    $s->ttl_kota, $s->ttl_tgl?->format('Y-m-d'),
                    $s->agama, $s->kelas, $s->jurusan, $s->tahun_masuk, $s->status,
                    $s->hp, $s->email, $s->alamat,
                    $s->nama_ayah, $s->nama_ibu, $s->nama_wali,
                    $s->hp_ortu, $s->pekerjaan_ortu, $s->catatan,
                    $s->created_at, $s->updated_at,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ─────────────────────────────────────────
    // IMPORT — Upload & proses CSV
    // ─────────────────────────────────────────
    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], ['file.required' => 'File CSV wajib dipilih.']);

        $file   = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        fgetcsv($handle); // skip header baris pertama

        $added = $skipped = $errors = 0;

        while (($row = fgetcsv($handle)) !== false) {
            // Kolom: NISN, NIS, Nama, JK, Kota, Tgl, Agama, Kelas, Jurusan, Tahun, Status, HP, Email, Alamat, Ayah, Ibu, Wali, HP Ortu, Pekerjaan
            if (empty(trim($row[2] ?? ''))) { $skipped++; continue; }
            try {
                Siswa::updateOrCreate(
                    ['nisn' => $row[0] ?: null],
                    [
                        'nis'            => $row[1]  ?: null,
                        'nama'           => trim($row[2]),
                        'jenis_kelamin'  => in_array($row[3], ['L','P']) ? $row[3] : null,
                        'ttl_kota'       => $row[4]  ?: null,
                        'ttl_tgl'        => $row[5]  ?: null,
                        'agama'          => $row[6]  ?: null,
                        'kelas'          => $row[7]  ?: null,
                        'jurusan'        => $row[8]  ?: null,
                        'tahun_masuk'    => $row[9]  ?: null,
                        'status'         => in_array($row[10], ['Aktif','Alumni','Mutasi','Dikeluarkan']) ? $row[10] : 'Aktif',
                        'hp'             => $row[11] ?: null,
                        'email'          => $row[12] ?: null,
                        'alamat'         => $row[13] ?: null,
                        'nama_ayah'      => $row[14] ?: null,
                        'nama_ibu'       => $row[15] ?: null,
                        'nama_wali'      => $row[16] ?: null,
                        'hp_ortu'        => $row[17] ?: null,
                        'pekerjaan_ortu' => $row[18] ?: null,
                    ]
                );
                $added++;
            } catch (\Exception) {
                $errors++;
            }
        }
        fclose($handle);

        return redirect()
            ->route('siswa.index')
            ->with('success', "Import selesai: {$added} ditambahkan/diperbarui, {$skipped} dilewati, {$errors} error.");
    }
}
