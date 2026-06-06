@extends('layouts.app')
@section('title', 'Edit: ' . $siswa->nama)

@section('content')

<div class="breadcrumb">
  <a href="{{ route('siswa.index') }}">Daftar Siswa</a>
  <span>›</span>
  <a href="{{ route('siswa.show', $siswa) }}">{{ $siswa->nama }}</a>
  <span>›</span>
  <span>Edit</span>
</div>

<div class="card" style="max-width:860px">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem">
    <div class="card-title" style="margin:0">✏️ Edit Data Siswa</div>
    <div style="font-family:var(--font-m);font-size:.7rem;color:var(--g400)">
      ID #{{ $siswa->id }} · Diperbarui {{ $siswa->updated_at->diffForHumans() }}
    </div>
  </div>

  <form method="POST" action="{{ route('siswa.update', $siswa) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('siswa._form', ['siswa' => $siswa, 'opsiKelas' => $opsiKelas])

    <div style="display:flex;gap:.75rem;margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--g200)">
      <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
      <a href="{{ route('siswa.show', $siswa) }}" class="btn btn-secondary">Batal</a>

      {{-- Tombol hapus di pojok kanan --}}
      <div style="margin-left:auto">
        <button type="button" class="btn btn-danger"
                onclick="if(confirm('Hapus data {{ addslashes($siswa->nama) }}? Tidak dapat dibatalkan.')) document.getElementById('del-form').submit()">
          🗑 Hapus Siswa
        </button>
      </div>
    </div>
  </form>

  <form id="del-form" method="POST" action="{{ route('siswa.destroy', $siswa) }}" style="display:none">
    @csrf @method('DELETE')
  </form>
</div>

@endsection
