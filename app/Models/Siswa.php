<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    /**
     * Kolom yang boleh diisi massal (mass assignment)
     */
    protected $fillable = [
        'nisn', 'nis', 'nama', 'jenis_kelamin', 'ttl_kota', 'ttl_tgl',
        'agama', 'kewarganegaraan', 'kelas', 'jurusan', 'tahun_masuk',
        'status', 'hp', 'email', 'alamat',
        'nama_ayah', 'nama_ibu', 'nama_wali', 'hp_ortu', 'pekerjaan_ortu',
        'foto', 'catatan',
    ];

    /**
     * Casting tipe data otomatis
     */
    protected $casts = [
        'ttl_tgl'     => 'date',
        'tahun_masuk' => 'integer',
    ];

    // ─────────────────────────────────────────
    // ACCESSOR — getter tambahan
    // ─────────────────────────────────────────

    /**
     * Nama lengkap dengan gelar (alias)
     */
    public function getNamaLengkapAttribute(): string
    {
        return $this->nama;
    }

    /**
     * Label jenis kelamin lengkap
     */
    public function getJkLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Umur berdasarkan tanggal lahir
     */
    public function getUmurAttribute(): ?int
    {
        return $this->ttl_tgl ? $this->ttl_tgl->age : null;
    }

    /**
     * URL foto profil (fallback ke avatar default)
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(storage_path('app/public/' . $this->foto))) {
            return asset('storage/' . $this->foto);
        }
        return asset('images/avatar-default.png');
    }

    /**
     * Tingkat kelas (X, XI, XII)
     */
    public function getTingkatAttribute(): ?string
    {
        if (!$this->kelas) return null;
        return explode('-', $this->kelas)[0] ?? $this->kelas;
    }

    // ─────────────────────────────────────────
    // LOCAL SCOPES — query reusable
    // ─────────────────────────────────────────

    /**
     * Filter siswa aktif: Siswa::aktif()->get()
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'Aktif');
    }

    /**
     * Filter berdasarkan kelas: Siswa::dikelas('XII-1')->get()
     */
    public function scopeDikelas(Builder $query, string $kelas): Builder
    {
        return $query->where('kelas', $kelas);
    }

    /**
     * Filter berdasarkan tingkat (X, XI, XII)
     */
    public function scopeTingkat(Builder $query, string $tingkat): Builder
    {
        return $query->where('kelas', 'like', $tingkat . '-%');
    }

    /**
     * Pencarian global: nama, nisn, nis, kelas
     */
    public function scopeCari(Builder $query, string $keyword): Builder
    {
        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('nama',  'like', "%{$keyword}%")
              ->orWhere('nisn', 'like', "%{$keyword}%")
              ->orWhere('nis',  'like', "%{$keyword}%")
              ->orWhere('kelas','like', "%{$keyword}%");
        });
    }

    // ─────────────────────────────────────────
    // STATIC HELPERS
    // ─────────────────────────────────────────

    /**
     * Opsi daftar kelas untuk form select
     */
    public static function opsiKelas(): array
    {
        return [
            'Kelas X'   => ['X-1','X-2','X-3','X-4','X-5'],
            'Kelas XI'  => ['XI-1','XI-2','XI-3','XI-4','XI-5'],
            'Kelas XII' => ['XII-1','XII-2','XII-3','XII-4','XII-5'],
        ];
    }

    /**
     * Statistik ringkasan
     */
    public static function statistik(): array
    {
        return [
            'total'    => static::count(),
            'aktif'    => static::where('status', 'Aktif')->count(),
            'alumni'   => static::where('status', 'Alumni')->count(),
            'mutasi'   => static::where('status', 'Mutasi')->count(),
            'laki'     => static::where('jenis_kelamin', 'L')->count(),
            'perempuan'=> static::where('jenis_kelamin', 'P')->count(),
            'kelas_x'  => static::aktif()->tingkat('X')->count(),
            'kelas_xi' => static::aktif()->tingkat('XI')->count(),
            'kelas_xii'=> static::aktif()->tingkat('XII')->count(),
        ];
    }
}
