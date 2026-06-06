{{--
  Partial form — dipakai di create.blade.php dan edit.blade.php
  Variable yang dibutuhkan: $siswa (bisa null untuk create), $opsiKelas
--}}

<div class="fg2">

  {{-- Baris 1: NISN & NIS --}}
  <div class="fg">
    <label class="flbl" for="nisn">NISN</label>
    <input class="fi @error('nisn') err @enderror" type="text" id="nisn" name="nisn"
           value="{{ old('nisn', $siswa->nisn ?? '') }}"
           placeholder="0012345678" maxlength="10" pattern="\d{10}">
    @error('nisn')<div class="ferr">{{ $message }}</div>@enderror
    <div class="fhint">10 digit angka, kosongkan jika belum ada</div>
  </div>

  <div class="fg">
    <label class="flbl" for="nis">NIS (Nomor Induk Sekolah)</label>
    <input class="fi @error('nis') err @enderror" type="text" id="nis" name="nis"
           value="{{ old('nis', $siswa->nis ?? '') }}" placeholder="2024001">
    @error('nis')<div class="ferr">{{ $message }}</div>@enderror
  </div>

  {{-- Nama --}}
  <div class="fg full">
    <label class="flbl" for="nama">Nama Lengkap <span class="req">*</span></label>
    <input class="fi @error('nama') err @enderror" type="text" id="nama" name="nama"
           value="{{ old('nama', $siswa->nama ?? '') }}"
           placeholder="Nama lengkap sesuai akta lahir" required>
    @error('nama')<div class="ferr">{{ $message }}</div>@enderror
  </div>

  {{-- JK & Agama --}}
  <div class="fg">
    <label class="flbl" for="jenis_kelamin">Jenis Kelamin <span class="req">*</span></label>
    <select class="fi @error('jenis_kelamin') err @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
      <option value="">Pilih...</option>
      <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
      <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
    </select>
    @error('jenis_kelamin')<div class="ferr">{{ $message }}</div>@enderror
  </div>

  <div class="fg">
    <label class="flbl" for="agama">Agama</label>
    <select class="fi" id="agama" name="agama">
      <option value="">Pilih...</option>
      @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
        <option value="{{ $a }}" {{ old('agama', $siswa->agama ?? 'Islam') == $a ? 'selected' : '' }}>{{ $a }}</option>
      @endforeach
    </select>
  </div>

  {{-- TTL --}}
  <div class="fg">
    <label class="flbl" for="ttl_kota">Tempat Lahir</label>
    <input class="fi" type="text" id="ttl_kota" name="ttl_kota"
           value="{{ old('ttl_kota', $siswa->ttl_kota ?? '') }}" placeholder="Kota">
  </div>

  <div class="fg">
    <label class="flbl" for="ttl_tgl">Tanggal Lahir</label>
    <input class="fi @error('ttl_tgl') err @enderror" type="date" id="ttl_tgl" name="ttl_tgl"
           value="{{ old('ttl_tgl', isset($siswa->ttl_tgl) ? $siswa->ttl_tgl->format('Y-m-d') : '') }}">
    @error('ttl_tgl')<div class="ferr">{{ $message }}</div>@enderror
  </div>

</div>

<hr style="border:none;border-top:1px solid var(--g200);margin:1.25rem 0">
<div style="font-family:var(--font-h);font-size:.9rem;font-weight:700;color:var(--g600);margin-bottom:1rem">📚 Data Akademik</div>

<div class="fg2">

  <div class="fg">
    <label class="flbl" for="kelas">Kelas <span class="req">*</span></label>
    <select class="fi @error('kelas') err @enderror" id="kelas" name="kelas" required>
      <option value="">Pilih kelas...</option>
      @foreach($opsiKelas as $group => $kelasList)
        <optgroup label="{{ $group }}">
          @foreach($kelasList as $k)
            <option value="{{ $k }}" {{ old('kelas', $siswa->kelas ?? '') == $k ? 'selected' : '' }}>{{ $k }}</option>
          @endforeach
        </optgroup>
      @endforeach
    </select>
    @error('kelas')<div class="ferr">{{ $message }}</div>@enderror
  </div>

  <div class="fg">
    <label class="flbl" for="jurusan">Jurusan</label>
    <select class="fi" id="jurusan" name="jurusan">
      <option value="">Pilih...</option>
      @foreach(['MIPA','IPS','Bahasa'] as $j)
        <option value="{{ $j }}" {{ old('jurusan', $siswa->jurusan ?? '') == $j ? 'selected' : '' }}>{{ $j }}</option>
      @endforeach
    </select>
  </div>

  <div class="fg">
    <label class="flbl" for="tahun_masuk">Tahun Masuk <span class="req">*</span></label>
    <input class="fi @error('tahun_masuk') err @enderror" type="number" id="tahun_masuk" name="tahun_masuk"
           value="{{ old('tahun_masuk', $siswa->tahun_masuk ?? date('Y')) }}"
           min="2000" max="{{ date('Y') + 1 }}" required>
    @error('tahun_masuk')<div class="ferr">{{ $message }}</div>@enderror
  </div>

  <div class="fg">
    <label class="flbl" for="status">Status <span class="req">*</span></label>
    <select class="fi @error('status') err @enderror" id="status" name="status" required>
      @foreach(['Aktif','Alumni','Mutasi','Dikeluarkan'] as $s)
        <option value="{{ $s }}" {{ old('status', $siswa->status ?? 'Aktif') == $s ? 'selected' : '' }}>{{ $s }}</option>
      @endforeach
    </select>
    @error('status')<div class="ferr">{{ $message }}</div>@enderror
  </div>

</div>

<hr style="border:none;border-top:1px solid var(--g200);margin:1.25rem 0">
<div style="font-family:var(--font-h);font-size:.9rem;font-weight:700;color:var(--g600);margin-bottom:1rem">📞 Kontak & Alamat</div>

<div class="fg2">

  <div class="fg">
    <label class="flbl" for="hp">No. HP / WhatsApp</label>
    <input class="fi" type="tel" id="hp" name="hp"
           value="{{ old('hp', $siswa->hp ?? '') }}" placeholder="+62 812-xxxx-xxxx">
  </div>

  <div class="fg">
    <label class="flbl" for="email">Email Siswa</label>
    <input class="fi @error('email') err @enderror" type="email" id="email" name="email"
           value="{{ old('email', $siswa->email ?? '') }}" placeholder="siswa@email.com">
    @error('email')<div class="ferr">{{ $message }}</div>@enderror
  </div>

  <div class="fg full">
    <label class="flbl" for="alamat">Alamat Lengkap</label>
    <textarea class="fi" id="alamat" name="alamat" rows="2"
              placeholder="Jl. ... No. ..., Kelurahan, Kecamatan, Kota">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
  </div>

</div>

<hr style="border:none;border-top:1px solid var(--g200);margin:1.25rem 0">
<div style="font-family:var(--font-h);font-size:.9rem;font-weight:700;color:var(--g600);margin-bottom:1rem">👨‍👩‍👦 Data Orang Tua / Wali</div>

<div class="fg2">

  <div class="fg">
    <label class="flbl" for="nama_ayah">Nama Ayah</label>
    <input class="fi" type="text" id="nama_ayah" name="nama_ayah"
           value="{{ old('nama_ayah', $siswa->nama_ayah ?? '') }}" placeholder="Nama ayah kandung">
  </div>

  <div class="fg">
    <label class="flbl" for="nama_ibu">Nama Ibu</label>
    <input class="fi" type="text" id="nama_ibu" name="nama_ibu"
           value="{{ old('nama_ibu', $siswa->nama_ibu ?? '') }}" placeholder="Nama ibu kandung">
  </div>

  <div class="fg">
    <label class="flbl" for="nama_wali">Nama Wali (jika ada)</label>
    <input class="fi" type="text" id="nama_wali" name="nama_wali"
           value="{{ old('nama_wali', $siswa->nama_wali ?? '') }}" placeholder="Nama wali siswa">
  </div>

  <div class="fg">
    <label class="flbl" for="hp_ortu">No. HP Orang Tua</label>
    <input class="fi" type="tel" id="hp_ortu" name="hp_ortu"
           value="{{ old('hp_ortu', $siswa->hp_ortu ?? '') }}" placeholder="+62 811-xxxx-xxxx">
  </div>

  <div class="fg">
    <label class="flbl" for="pekerjaan_ortu">Pekerjaan Orang Tua</label>
    <input class="fi" type="text" id="pekerjaan_ortu" name="pekerjaan_ortu"
           value="{{ old('pekerjaan_ortu', $siswa->pekerjaan_ortu ?? '') }}" placeholder="PNS / Wiraswasta / dll">
  </div>

  <div class="fg">
    <label class="flbl" for="foto">Foto Profil Siswa</label>

    {{-- Preview area --}}
    <div class="foto-upload-wrap" id="fotoWrap">

      {{-- Tampilan saat sudah ada foto (edit) --}}
      @if(isset($siswa) && $siswa->foto)
        <div class="foto-preview-box" id="fotoPreviewBox">
          <img src="{{ $siswa->foto_url }}" alt="Foto {{ $siswa->nama }}"
               class="foto-preview-img" id="fotoPreviewImg">
          <div class="foto-preview-overlay">
            <span class="foto-change-hint">Klik untuk ganti foto</span>
          </div>
        </div>
      @else
        <div class="foto-preview-box foto-empty" id="fotoPreviewBox">
          <div class="foto-empty-icon" id="fotoEmptyIcon">📷</div>
          <div class="foto-empty-txt">Klik atau seret foto ke sini</div>
          <img src="" alt="" class="foto-preview-img" id="fotoPreviewImg"
               style="display:none; width:100%; height:100%; object-fit:cover; object-position:top; border-radius:8px;">
        </div>
      @endif

      {{-- Input file tersembunyi --}}
      <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
             style="display:none" onchange="handleFotoChange(this)">

      {{-- Tombol aksi --}}
      <div class="foto-actions">
        <button type="button" class="btn btn-secondary btn-sm"
                onclick="document.getElementById('foto').click()">
          📁 {{ isset($siswa) && $siswa->foto ? 'Ganti Foto' : 'Pilih Foto' }}
        </button>
        @if(isset($siswa) && $siswa->foto)
          <label class="foto-hapus-label">
            <input type="checkbox" name="hapus_foto" value="1" id="hapusFoto"
                   onchange="handleHapusFoto(this)"> Hapus foto
          </label>
        @endif
      </div>

      {{-- Info file terpilih --}}
      <div class="foto-file-info" id="fotoFileInfo" style="display:none"></div>

    </div>

    @error('foto')<div class="ferr">{{ $message }}</div>@enderror
    <div class="fhint">Format: JPG, PNG, atau WebP · Maks 2 MB · Disarankan foto wajah 1:1</div>
  </div>

  @push('scripts')
  <script>
  function handleFotoChange(input) {
    const file = input.files[0];
    if (!file) return;

    // Validasi ukuran
    if (file.size > 2 * 1024 * 1024) {
      alert('Ukuran foto terlalu besar. Maksimal 2 MB.');
      input.value = '';
      return;
    }

    // Preview
    const reader = new FileReader();
    reader.onload = (e) => {
      const box = document.getElementById('fotoPreviewBox');
      const img = document.getElementById('fotoPreviewImg');
      const emptyIcon = document.getElementById('fotoEmptyIcon');
      const emptyTxt  = box.querySelector('.foto-empty-txt');

      img.src = e.target.result;
      img.style.display = 'block';
      if (emptyIcon) emptyIcon.style.display = 'none';
      if (emptyTxt)  emptyTxt.style.display  = 'none';
      box.classList.remove('foto-empty');

      // Info nama file
      const info = document.getElementById('fotoFileInfo');
      const kb = (file.size / 1024).toFixed(0);
      info.textContent = `✅  ${file.name}  (${kb} KB)`;
      info.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }

  function handleHapusFoto(cb) {
    const box  = document.getElementById('fotoPreviewBox');
    const img  = document.getElementById('fotoPreviewImg');
    if (cb.checked) {
      img.style.opacity = '0.3';
      box.style.outline = '2px dashed #DC2626';
    } else {
      img.style.opacity = '1';
      box.style.outline = 'none';
    }
  }

  // Drag & drop
  const wrap = document.getElementById('fotoWrap');
  if (wrap) {
    wrap.addEventListener('dragover', (e) => { e.preventDefault(); wrap.classList.add('drag-over'); });
    wrap.addEventListener('dragleave', () => wrap.classList.remove('drag-over'));
    wrap.addEventListener('drop', (e) => {
      e.preventDefault();
      wrap.classList.remove('drag-over');
      const dt = e.dataTransfer;
      if (dt.files.length) {
        const input = document.getElementById('foto');
        input.files = dt.files;
        handleFotoChange(input);
      }
    });
    // Klik area preview juga buka file picker
    document.getElementById('fotoPreviewBox').addEventListener('click', () => {
      document.getElementById('foto').click();
    });
  }
  </script>
  @endpush

  <div class="fg full">
    <label class="flbl" for="catatan">Catatan Tambahan</label>
    <textarea class="fi" id="catatan" name="catatan" rows="2"
              placeholder="Catatan khusus tentang siswa (opsional)">{{ old('catatan', $siswa->catatan ?? '') }}</textarea>
  </div>

</div>
