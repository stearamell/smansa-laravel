<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — SMAN 1 Bandar Lampung</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{--maroon:#9B2626;--maroon-dk:#5A1313;--gold:#D4A843;--g200:#E4E4E7;--g400:#A1A1AA;--g600:#52525B;--g800:#18181B;--red:#DC2626;--font-h:'Fraunces',serif;--font-b:'Plus Jakarta Sans',sans-serif}
html,body{height:100%;font-family:var(--font-b)}
body{display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--maroon-dk);position:relative;overflow:hidden}
body::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(212,168,67,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(212,168,67,.04) 1px,transparent 1px);background-size:64px 64px}
.card{position:relative;z-index:1;background:#fff;border-radius:20px;padding:2.5rem;width:100%;max-width:420px;box-shadow:0 24px 64px rgba(0,0,0,.3)}
.logo{display:flex;align-items:center;gap:.85rem;margin-bottom:1.75rem;padding-bottom:1.5rem;border-bottom:1px solid var(--g200)}
.emblem{width:46px;height:46px;background:var(--maroon-dk);border-radius:12px;display:flex;align-items:center;justify-content:center;font-family:var(--font-h);font-weight:900;font-size:1.3rem;color:var(--gold);flex-shrink:0}
.logo-name{font-family:var(--font-h);font-size:.92rem;font-weight:700;color:var(--maroon-dk)}
.logo-sub{font-size:.68rem;color:var(--g400);margin-top:.12rem}
h1{font-family:var(--font-h);font-size:1.55rem;font-weight:700;color:var(--g800);margin-bottom:.3rem}
.subtitle{font-size:.83rem;color:var(--g400);margin-bottom:1.75rem}
.fg{margin-bottom:1rem}
.flbl{display:block;font-size:.7rem;font-weight:600;color:var(--g600);margin-bottom:.3rem;letter-spacing:.04em}
.fi{width:100%;padding:.68rem .9rem;border:1.5px solid var(--g200);border-radius:9px;font-family:var(--font-b);font-size:.86rem;color:var(--g800);outline:none;background:#FAFAFA;transition:all .2s}
.fi:focus{border-color:var(--maroon);background:#fff;box-shadow:0 0 0 3px rgba(155,38,38,.1)}
.fi.is-invalid{border-color:var(--red)}
.invalid-feedback{font-size:.7rem;color:var(--red);margin-top:.25rem}
.pw-wrap{position:relative}
.pw-toggle{position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:.9rem;color:var(--g400)}
.remember{display:flex;align-items:center;gap:.5rem;font-size:.8rem;color:var(--g600);margin-bottom:1.25rem;cursor:pointer}
.remember input{accent-color:var(--maroon);cursor:pointer}
.btn-login{width:100%;padding:.82rem;background:var(--maroon-dk);color:#fff;border:none;border-radius:10px;font-family:var(--font-b);font-size:.9rem;font-weight:700;cursor:pointer;transition:all .2s}
.btn-login:hover{background:var(--maroon);box-shadow:0 6px 18px rgba(90,19,19,.3)}
.hint{text-align:center;margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--g200);font-size:.72rem;color:var(--g400);line-height:1.7}
.hint strong{color:var(--maroon-dk)}
@if(session('success'))
.alert-success{background:#DCFCE7;border:1px solid rgba(22,163,74,.25);color:#15803D;padding:.7rem 1rem;border-radius:8px;font-size:.82rem;margin-bottom:1rem}
@endif
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <div class="emblem">1</div>
    <div>
      <div class="logo-name">SMA Negeri 1 Bandar Lampung</div>
      <div class="logo-sub">Sistem Informasi Manajemen Sekolah</div>
    </div>
  </div>

  <h1>Selamat Datang</h1>
  <p class="subtitle">Masuk untuk mengelola data siswa</p>

  {{-- Flash success (misal setelah logout) --}}
  @if(session('success'))
    <div class="alert-success">✓ {{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('login.post') }}">
    @csrf

    <div class="fg">
      <label class="flbl" for="username">Username</label>
      <input class="fi @error('username') is-invalid @enderror"
             type="text" id="username" name="username"
             value="{{ old('username') }}"
             placeholder="admin" autocomplete="username" autofocus>
      @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="fg">
      <label class="flbl" for="password">Password</label>
      <div class="pw-wrap">
        <input class="fi @error('password') is-invalid @enderror"
               type="password" id="password" name="password"
               placeholder="••••••••" autocomplete="current-password">
        <button type="button" class="pw-toggle" onclick="togglePw()">👁</button>
      </div>
      @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <label class="remember">
      <input type="checkbox" name="remember"> Ingat saya selama 7 hari
    </label>

    <button type="submit" class="btn-login">Masuk →</button>
  </form>

  <div class="hint">
    Login default: <strong>admin</strong> / <strong>smansa2025</strong><br>
    Ganti password setelah login pertama via menu profil.
  </div>

  <div style="margin-top:1.25rem;text-align:center">
    <a href="javascript:history.back()" style="font-size:0.75rem;color:#A1A1AA;text-decoration:none">
      ← Kembali ke Website SMANSA
    </a>
  </div>
</div>
<script>
function togglePw(){
  const p=document.getElementById('password');
  p.type=p.type==='password'?'text':'password';
}
</script>
</body>
</html>
