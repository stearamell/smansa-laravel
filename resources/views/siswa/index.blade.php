@extends('layouts.app')
@section('title', 'Daftar Siswa')

@section('content')

{{-- Flash messages --}}
@if(session('success'))
  <div class="flash flash-success"><span class="flash-icon">✓</span>{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="flash flash-error"><span class="flash-icon">✕</span>{{ session('error') }}</div>
@endif

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:.85rem;margin-bottom:1.5rem">
  <div class="card" style="padding:1.1rem 1.25rem;display:flex;align-items:center;gap:.85rem">
    <div style="width:40px;height:40px;border-radius:9px;background:var(--blue-bg);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0">👥</div>
    <div><div style="font-size:.67rem;color:var(--g400);font-family:var(--font-m);letter-spacing:.06em;text-transform:uppercase">Total</div>
    <div style="font-family:var(--font-h);font-size:1.55rem;font-weight:700;line-height:1">{{ $stats['total'] }}</div></div>
  </div>
  <div class="card" style="padding:1.1rem 1.25rem;display:flex;align-items:center;gap:.85rem">
    <div style="width:40px;height:40px;border-radius:9px;background:var(--green-bg);display:flex;align-items:center;justify-content:center;font-size:1.1rem">✅</div>
    <div><div style="font-size:.67rem;color:var(--g400);font-family:var(--font-m);letter-spacing:.06em;text-transform:uppercase">Aktif</div>
    <div style="font-family:var(--font-h);font-size:1.55rem;font-weight:700;line-height:1">{{ $stats['aktif'] }}</div></div>
  </div>
  <div class="card" style="padding:1.1rem 1.25rem;display:flex;align-items:center;gap:.85rem">
    <div style="width:40px;height:40px;border-radius:9px;background:var(--orange-bg);display:flex;align-items:center;justify-content:center;font-size:1.1rem">🎓</div>
    <div><div style="font-size:.67rem;color:var(--g400);font-family:var(--font-m);letter-spacing:.06em;text-transform:uppercase">Alumni</div>
    <div style="font-family:var(--font-h);font-size:1.55rem;font-weight:700;line-height:1">{{ $stats['alumni'] }}</div></div>
  </div>
  <div class="card" style="padding:1.1rem 1.25rem;display:flex;align-items:center;gap:.85rem">
    <div style="width:40px;height:40px;border-radius:9px;background:#EDE9FE;display:flex;align-items:center;justify-content:center;font-size:1.1rem">🏫</div>
    <div><div style="font-size:.67rem;color:var(--g400);font-family:var(--font-m);letter-spacing:.06em;text-transform:uppercase">Kelas XII</div>
    <div style="font-family:var(--font-h);font-size:1.55rem;font-weight:700;line-height:1">{{ $stats['kelas_xii'] }}</div></div>
  </div>
  <div class="card" style="padding:1.1rem 1.25rem;display:flex;align-items:center;gap:.85rem">
    <div style="width:40px;height:40px;border-radius:9px;background:var(--red-bg);display:flex;align-items:center;justify-content:center;font-size:1.1rem">🔄</div>
    <div><div style="font-size:.67rem;color:var(--g400);font-family:var(--font-m);letter-spacing:.06em;text-transform:uppercase">Mutasi</div>
    <div style="font-family:var(--font-h);font-size:1.55rem;font-weight:700;line-height:1">{{ $stats['mutasi'] }}</div></div>
  </div>
</div>

{{-- Toolbar --}}
<div class="card" style="padding:.85rem 1.1rem;margin-bottom:.85rem">
  <form method="GET" action="{{ route('siswa.index') }}" id="filter-form"
        style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap">

    {{-- Search --}}
    <div style="flex:1;min-width:200px;position:relative">
      <span style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:var(--g400);font-size:.82rem;pointer-events:none">🔍</span>
      <input class="fi" type="text" name="q" value="{{ request('q') }}"
             placeholder="Cari nama, NISN, kelas..."
             style="padding-left:2.1rem;margin:0"
             oninput="clearTimeout(st);st=setTimeout(()=>this.form.submit(),400)">
    </div>

    {{-- Filter kelas --}}
    <select class="fi" name="kelas" style="width:auto;margin:0" onchange="this.form.submit()">
      <option value="">Semua Kelas</option>
      @foreach(array_keys(App\Models\Siswa::opsiKelas()) as $group)
        <optgroup label="{{ $group }}">
          @foreach(App\Models\Siswa::opsiKelas()[$group] as $k)
            <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
          @endforeach
        </optgroup>
      @endforeach
    </select>

    <select class="fi" name="jk" style="width:auto;margin:0" onchange="this.form.submit()">
      <option value="">Semua JK</option>
      <option value="L" {{ request('jk')=='L' ? 'selected' : '' }}>Laki-laki</option>
      <option value="P" {{ request('jk')=='P' ? 'selected' : '' }}>Perempuan</option>
    </select>

    <select class="fi" name="status" style="width:auto;margin:0" onchange="this.form.submit()">
      <option value="">Semua Status</option>
      @foreach(['Aktif','Alumni','Mutasi','Dikeluarkan'] as $s)
        <option value="{{ $s }}" {{ request('status')==$s ? 'selected' : '' }}>{{ $s }}</option>
      @endforeach
    </select>

    <select class="fi" name="jurusan" style="width:auto;margin:0" onchange="this.form.submit()">
      <option value="">Semua Jurusan</option>
      @foreach(['MIPA','IPS','Bahasa'] as $j)
        <option value="{{ $j }}" {{ request('jurusan')==$j ? 'selected' : '' }}>{{ $j }}</option>
      @endforeach
    </select>

    <input type="hidden" name="sort" value="{{ request('sort','nama') }}">
    <input type="hidden" name="dir"  value="{{ request('dir','asc') }}">
    <input type="hidden" name="per_page" value="{{ request('per_page',25) }}">

    @if(request()->anyFilled(['q','kelas','jk','status','jurusan']))
      <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm">✕ Reset</a>
    @endif

    @auth
      @if(auth()->user()->isAdmin())
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">＋ Tambah Siswa</a>
      @endif
    @endauth

    <a href="{{ route('siswa.export') }}" class="btn btn-success">↓ Export CSV</a>

    @if(auth()->user()->isAdmin())
      <button type="button" class="btn btn-info" onclick="document.getElementById('imp-file').click()">↑ Import</button>
      <input type="file" id="imp-file" name="file" accept=".csv,.txt" style="display:none"
             onchange="document.getElementById('import-form').submit()">
    @endif
  </form>
</div>

{{-- Import form (terpisah karena beda action & method) --}}
@if(auth()->user()->isAdmin())
<form id="import-form" method="POST" action="{{ route('siswa.import') }}" enctype="multipart/form-data" style="display:none">
  @csrf
  <input type="file" name="file" id="imp-file-hidden">
</form>
<script>
document.getElementById('imp-file').addEventListener('change', function() {
  document.getElementById('imp-file-hidden').files = this.files;
  document.getElementById('import-form').submit();
});
</script>
@endif

{{-- Table --}}
<div class="tbl-wrap">
  <div class="tbl-bar">
    <div class="tbl-bar-title">Daftar Siswa</div>
    <div style="display:flex;align-items:center;gap:.75rem">
      <div class="tbl-bar-count">{{ $siswa->total() }} SISWA DITEMUKAN</div>
      <select class="fi" style="width:auto;padding:.3rem .6rem;font-size:.75rem;margin:0"
              onchange="window.location='{{ request()->fullUrlWithQuery(['per_page' => '']) }}'.replace(/per_page=[^&]*/,'per_page='+this.value)">
        @foreach([10,25,50,100] as $n)
          <option value="{{ $n }}" {{ request('per_page',25)==$n ? 'selected' : '' }}>{{ $n }} / hal</option>
        @endforeach
      </select>
    </div>
  </div>

  <div style="overflow-x:auto">
    <table class="tbl">
      <thead>
        <tr>
          @php
            function sortLink($col, $label, $currentSort, $currentDir) {
              $dir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
              $arrow = $currentSort === $col ? ($currentDir === 'asc' ? '↑' : '↓') : '↕';
              $class = $currentSort === $col ? 'sorted' : '';
              $url = request()->fullUrlWithQuery(['sort' => $col, 'dir' => $dir, 'page' => 1]);
              return "<th class='$class'><a href='$url'>$label <small>$arrow</small></a></th>";
            }
          @endphp
          {!! sortLink('nisn',       'NISN',       request('sort','nama'), request('dir','asc')) !!}
          {!! sortLink('nama',       'Nama Siswa', request('sort','nama'), request('dir','asc')) !!}
          {!! sortLink('kelas',      'Kelas',      request('sort','nama'), request('dir','asc')) !!}
          <th>Jurusan</th>
          {!! sortLink('jenis_kelamin', 'JK',      request('sort','nama'), request('dir','asc')) !!}
          {!! sortLink('tahun_masuk','T. Masuk',   request('sort','nama'), request('dir','asc')) !!}
          {!! sortLink('status',     'Status',     request('sort','nama'), request('dir','asc')) !!}
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($siswa as $s)
          <tr>
            <td><span class="td-mono">{{ $s->nisn ?? '—' }}</span></td>
            <td>
              <a href="{{ route('siswa.show', $s) }}" class="td-bold" style="color:var(--maroon-dk);text-decoration:none">
                {{ $s->nama }}
              </a>
            </td>
            <td><span class="td-mono">{{ $s->kelas ?? '—' }}</span></td>
            <td>
              @if($s->jurusan)
                <span class="badge b-{{ strtolower($s->jurusan) }}">{{ $s->jurusan }}</span>
              @else —
              @endif
            </td>
            <td>
              <span class="badge {{ $s->jenis_kelamin === 'L' ? 'b-l' : 'b-p' }}">
                {{ $s->jk_label }}
              </span>
            </td>
            <td>{{ $s->tahun_masuk ?? '—' }}</td>
            <td>
              @php $badgeMap = ['Aktif'=>'b-aktif','Alumni'=>'b-alumni','Mutasi'=>'b-mutasi','Dikeluarkan'=>'b-dikeluarkan'] @endphp
              <span class="badge {{ $badgeMap[$s->status] ?? '' }}">{{ $s->status }}</span>
            </td>
            <td>
              <div class="acts">
                <a href="{{ route('siswa.show', $s) }}" class="actbtn view" title="Detail">👁</a>
                @if(auth()->user()->isAdmin())
                  <a href="{{ route('siswa.edit', $s) }}" class="actbtn edit" title="Edit">✏️</a>
                  <button class="actbtn del" title="Hapus"
                          onclick="if(confirm('Hapus data {{ addslashes($s->nama) }}? Tindakan ini tidak dapat dibatalkan.')) document.getElementById('del-{{ $s->id }}').submit()">
                    🗑
                  </button>
                  <form id="del-{{ $s->id }}" method="POST" action="{{ route('siswa.destroy', $s) }}" style="display:none">
                    @csrf @method('DELETE')
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" style="padding:3.5rem;text-align:center">
              <div style="font-size:2.5rem;margin-bottom:.75rem;opacity:.3">🔍</div>
              <div style="font-size:.88rem;color:var(--g400)">Tidak ada siswa yang sesuai filter</div>
              <a href="{{ route('siswa.index') }}" style="font-size:.8rem;color:var(--maroon-lt);margin-top:.5rem;display:inline-block">Reset filter →</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- Pagination --}}
@if($siswa->hasPages())
  <div class="pgbar">
    <div class="pg-info-txt">
      Menampilkan {{ $siswa->firstItem() }}–{{ $siswa->lastItem() }} dari {{ $siswa->total() }} siswa
    </div>
    {{ $siswa->links() }}
  </div>
@endif

@endsection

@push('scripts')
<script>let st;</script>
@endpush
