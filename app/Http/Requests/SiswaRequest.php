<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        // Saat update, abaikan NISN milik siswa yang sedang diedit
        $siswaId = $this->route('siswa')?->id;

        return [
            'nisn'           => ['nullable', 'digits:10', Rule::unique('siswa', 'nisn')->ignore($siswaId)],
            'nis'            => ['nullable', 'string', 'max:20'],
            'nama'           => ['required', 'string', 'max:150'],
            'jenis_kelamin'  => ['required', Rule::in(['L', 'P'])],
            'ttl_kota'       => ['nullable', 'string', 'max:80'],
            'ttl_tgl'        => ['nullable', 'date', 'before:today'],
            'agama'          => ['nullable', 'string', 'max:30'],
            'kelas'          => ['required', 'string', 'max:20'],
            'jurusan'        => ['nullable', Rule::in(['MIPA', 'IPS', 'Bahasa'])],
            'tahun_masuk'    => ['required', 'integer', 'min:2000', 'max:' . (date('Y') + 1)],
            'status'         => ['required', Rule::in(['Aktif', 'Alumni', 'Mutasi', 'Dikeluarkan'])],
            'hp'             => ['nullable', 'string', 'max:20'],
            'email'          => ['nullable', 'email', 'max:100'],
            'alamat'         => ['nullable', 'string'],
            'nama_ayah'      => ['nullable', 'string', 'max:150'],
            'nama_ibu'       => ['nullable', 'string', 'max:150'],
            'nama_wali'      => ['nullable', 'string', 'max:150'],
            'hp_ortu'        => ['nullable', 'string', 'max:20'],
            'pekerjaan_ortu' => ['nullable', 'string', 'max:80'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'catatan'        => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nisn.digits'         => 'NISN harus tepat 10 digit angka.',
            'nisn.unique'         => 'NISN sudah terdaftar untuk siswa lain.',
            'nama.required'       => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'kelas.required'      => 'Kelas wajib dipilih.',
            'tahun_masuk.required'=> 'Tahun masuk wajib diisi.',
            'tahun_masuk.integer' => 'Tahun masuk harus berupa angka.',
            'ttl_tgl.before'      => 'Tanggal lahir harus sebelum hari ini.',
            'foto.image'          => 'File harus berupa gambar.',
            'foto.max'            => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
