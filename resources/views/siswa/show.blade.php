@extends('layouts.app')
@section('title', $siswa->nama)

@section('content')

<div class="breadcrumb">
  <a href="{{ route('siswa.index') }}">Daftar Siswa</a>
  <span>›</span>
  <span>{{ $siswa->nama }}</span>
</div>

@if(session('success'))
  <div class="flash flash-success"><span class="flash-icon">✓</span>{{ session('success') }}</div>
@endif

@php
  $badgeMap = ['Aktif'=>'b-aktif','Alumni'=>'b-alumni','Mutasi'=>'b-mutasi','Dikeluarkan'=>'b-dikeluarkan'];
@endphp

<div style="display:grid;grid-template-columns:280px 1fr;gap:1.25rem;align-items:start">

  {{-- Kartu kiri: foto & aksi --}}
  <div>
    <div class="card" style="text-align:center;padding:1.75rem 1.5rem">
      <div style="width:90px;height:90px;border-radius:50%;background:var(--maroon-dk);display:flex;align-items:center;justify-content:center;font-size:2.5rem;margin:0 auto 1rem">
        {{ $siswa->jenis_kelamin === 'L' ? '👦' : '👧' }}
      </div>
      <div style="font-family:var(--font-h);font-size:1.1rem;font-weight:700;color:var(--maroon-dk);margin-bottom:.35rem">
        {{ $siswa->nama }}
      </div>
      <div style="font-family:var(--font-m);font-size:.7rem;color:var(--g400);margin-bottom:.75rem">
        {{ $siswa->nisn ?? 'NISN —' }}
      </div>
      <div style="display:flex;gap:.4rem;justify-content:center;flex-wrap:wrap;margin-bottom:1.25rem">
        <span class="badge {{ $badgeMap[$siswa->status] ?? '' }}">{{ $siswa->status }}</span>
        <span class="badge {{ $siswa->jenis_kelamin === 'L' ? 'b-l' : 'b-p' }}">{{ $siswa->jk_label }}</span>
        @if($siswa->jurusan)
          <span class="badge b-{{ strtolower($siswa->jurusan) }}">{{ $siswa->jurusan }}</span>
        @endif
      </div>

      @if(auth()->user()->isAdmin())
        <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-primary" style="width:100%;justify-content:center;margin-bottom:.5rem">
          ✏️ Edit Data
        </a>
        <button class="btn btn-danger" style="width:100%;justify-content:center"
                onclick="if(confirm('Hapus data {{ addslashes($siswa->nama) }}?')) document.getElementById('del').submit()">
          🗑 Hapus Siswa
        </button>
        <form id="del" method="POST" action="{{ route('siswa.destroy', $siswa) }}" style="display:none">
          @csrf @method('DELETE')
        </form>
      @endif
    </div>

    {{-- Meta --}}
    <div class="card" style="margin-top:.85rem;padding:1.1rem 1.25rem">
      <div style="font-size:.68rem;font-family:var(--font-m);color:var(--g400);letter-spacing:.06em;text-transform:uppercase;margin-bottom:.65rem">Info Sistem</div>
      <div style="font-size:.78rem;color:var(--g600);line-height:2">
        <div><span style="color:var(--g400)">ID</span> &nbsp; #{{ $siswa->id }}</div>
        <div><span style="color:var(--g400)">Dibuat</span> &nbsp; {{ $siswa->created_at->format('d M Y, H:i') }}</div>
        <div><span style="color:var(--g400)">Diperbarui</span> &nbsp; {{ $siswa->updated_at->diffForHumans() }}</div>
      </div>
    </div>
  </div>

  {{-- Kartu kanan: detail lengkap --}}
  <div class="card">
    <div class="card-title">📋 Data Lengkap Siswa</div>

    {{-- Identitas --}}
    <div style="margin-bottom:1.5rem">
      <div style="font-family:var(--font-m);font-size:.65rem;letter-spacing:.09em;text-transform:uppercase;color:var(--g400);border-bottom:1px solid var(--g200);padding-bottom:.5rem;margin-bottom:.85rem">Identitas Pribadi</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem">
        @include('siswa._detail_item', ['label' => 'NISN',          'value' => $siswa->nisn])
        @include('siswa._detail_item', ['label' => 'NIS',           'value' => $siswa->nis])
        @include('siswa._detail_item', ['label' => 'Jenis Kelamin', 'value' => $siswa->jk_label])
        @include('siswa._detail_item', ['label' => 'Agama',         'value' => $siswa->agama])
        @include('siswa._detail_item', ['label' => 'Tempat Lahir',  'value' => $siswa->ttl_kota, 'full' => false])
        @include('siswa._detail_item', ['label' => 'Tanggal Lahir', 'value' => $siswa->ttl_tgl?->format('d F Y') . ($siswa->umur ? " ({$siswa->umur} tahun)" : '')])
      </div>
    </div>

    {{-- Akademik --}}
    <div style="margin-bottom:1.5rem">
      <div style="font-family:var(--font-m);font-size:.65rem;letter-spacing:.09em;text-transform:uppercase;color:var(--g400);border-bottom:1px solid var(--g200);padding-bottom:.5rem;margin-bottom:.85rem">Data Akademik</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem">
        @include('siswa._detail_item', ['label' => 'Kelas',       'value' => $siswa->kelas])
        @include('siswa._detail_item', ['label' => 'Jurusan',     'value' => $siswa->jurusan])
        @include('siswa._detail_item', ['label' => 'Tahun Masuk', 'value' => $siswa->tahun_masuk])
        @include('siswa._detail_item', ['label' => 'Status',      'value' => $siswa->status])
      </div>
    </div>

    {{-- Kontak --}}
    <div style="margin-bottom:1.5rem">
      <div style="font-family:var(--font-m);font-size:.65rem;letter-spacing:.09em;text-transform:uppercase;color:var(--g400);border-bottom:1px solid var(--g200);padding-bottom:.5rem;margin-bottom:.85rem">Kontak & Alamat</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem">
        @include('siswa._detail_item', ['label' => 'No. HP/WA', 'value' => $siswa->hp])
        @include('siswa._detail_item', ['label' => 'Email',     'value' => $siswa->email])
      </div>
      @if($siswa->alamat)
        <div style="background:var(--g50);border-radius:8px;padding:.7rem .9rem;margin-top:.6rem">
          <div style="font-family:var(--font-m);font-size:.6rem;letter-spacing:.08em;color:var(--g400);text-transform:uppercase;margin-bottom:.2rem">Alamat</div>
          <div style="font-size:.84rem;font-weight:500;color:var(--g800)">{{ $siswa->alamat }}</div>
        </div>
      @endif
    </div>

    {{-- Orang Tua --}}
    <div @if(!$siswa->catatan) style="margin-bottom:0" @else style="margin-bottom:1.5rem" @endif>
      <div style="font-family:var(--font-m);font-size:.65rem;letter-spacing:.09em;text-transform:uppercase;color:var(--g400);border-bottom:1px solid var(--g200);padding-bottom:.5rem;margin-bottom:.85rem">Data Orang Tua / Wali</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem">
        @include('siswa._detail_item', ['label' => 'Nama Ayah',       'value' => $siswa->nama_ayah])
        @include('siswa._detail_item', ['label' => 'Nama Ibu',        'value' => $siswa->nama_ibu])
        @include('siswa._detail_item', ['label' => 'Nama Wali',       'value' => $siswa->nama_wali])
        @include('siswa._detail_item', ['label' => 'HP Orang Tua',    'value' => $siswa->hp_ortu])
        @include('siswa._detail_item', ['label' => 'Pekerjaan Ortu',  'value' => $siswa->pekerjaan_ortu])
      </div>
    </div>

    {{-- Catatan --}}
    @if($siswa->catatan)
      <div>
        <div style="font-family:var(--font-m);font-size:.65rem;letter-spacing:.09em;text-transform:uppercase;color:var(--g400);border-bottom:1px solid var(--g200);padding-bottom:.5rem;margin-bottom:.85rem">Catatan</div>
        <div style="background:var(--g50);border-radius:8px;padding:.85rem 1rem;font-size:.84rem;color:var(--g800);line-height:1.65;white-space:pre-wrap">{{ $siswa->catatan }}</div>
      </div>
    @endif
  </div>

</div>

@endsection
