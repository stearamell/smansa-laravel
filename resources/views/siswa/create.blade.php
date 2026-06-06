@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')

<div class="breadcrumb">
  <a href="{{ route('siswa.index') }}">Daftar Siswa</a>
  <span>›</span>
  <span>Tambah Siswa Baru</span>
</div>

<div class="card" style="max-width:860px">
  <div class="card-title">＋ Tambah Siswa Baru</div>

  <form method="POST" action="{{ route('siswa.store') }}" enctype="multipart/form-data">
    @csrf
    @include('siswa._form', ['siswa' => null, 'opsiKelas' => $opsiKelas])

    <div style="display:flex;gap:.75rem;margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--g200)">
      <button type="submit" class="btn btn-primary">💾 Simpan Data Siswa</button>
      <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

@endsection
