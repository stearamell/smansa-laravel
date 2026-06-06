<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Data Siswa') — SMAN 1 Bandar Lampung</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --maroon:#9B2626;--maroon-dk:#5A1313;--maroon-lt:#C44040;
  --gold:#D4A843;--gold-lt:#E8C46A;
  --g50:#FAFAFA;--g100:#F4F4F5;--g200:#E4E4E7;
  --g400:#A1A1AA;--g600:#52525B;--g800:#18181B;
  --green:#16A34A;--green-bg:#DCFCE7;
  --blue:#2563EB;--blue-bg:#DBEAFE;
  --orange:#EA580C;--orange-bg:#FFEDD5;
  --red:#DC2626;--red-bg:#FEE2E2;
  --font-h:'Fraunces',Georgia,serif;
  --font-b:'Plus Jakarta Sans',sans-serif;
  --font-m:'Fira Code',monospace;
  --radius:10px;
  --shadow:0 2px 8px rgba(0,0,0,.07);
  --shadow-lg:0 12px 40px rgba(0,0,0,.14);
  --ease:cubic-bezier(.4,0,.2,1);
}
html{font-size:16px}
body{font-family:var(--font-b);background:var(--g100);color:var(--g800);min-height:100vh}
button,input,select,textarea{font-family:var(--font-b)}
a{text-decoration:none;color:inherit}

/* ── TOPBAR ── */
.topbar{background:var(--maroon-dk);border-bottom:2px solid var(--gold);padding:0 1.5rem;height:58px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:200;gap:1rem}
.topbar-l{display:flex;align-items:center;gap:.85rem;flex-shrink:0}
.emblem{width:36px;height:36px;background:var(--gold);border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:var(--font-h);font-weight:900;font-size:1rem;color:var(--maroon-dk);flex-shrink:0}
.topbar-title{font-family:var(--font-h);font-size:1rem;font-weight:700;color:#fff;line-height:1.2}
.topbar-sub{font-family:var(--font-m);font-size:.6rem;color:rgba(212,168,67,.7);letter-spacing:.08em}
.topbar-r{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}
.topbar-btn{display:flex;align-items:center;gap:.35rem;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.13);color:rgba(255,255,255,.75);padding:.38rem .85rem;border-radius:100px;font-size:.75rem;font-weight:600;cursor:pointer;transition:all .2s}
.topbar-btn:hover{background:rgba(212,168,67,.15);border-color:var(--gold);color:var(--gold)}
.user-pill{display:flex;align-items:center;gap:.4rem;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:100px;padding:.3rem .75rem .3rem .4rem}
.user-ava{width:26px;height:26px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:.72rem;color:var(--maroon-dk);font-weight:700;flex-shrink:0}
.user-name{font-size:.78rem;font-weight:600;color:#fff}
.user-role{font-family:var(--font-m);font-size:.58rem;color:rgba(212,168,67,.7);margin-left:.25rem}

/* ── MAIN ── */
.page{max-width:1400px;margin:0 auto;padding:1.75rem}

/* ── BREADCRUMB ── */
.breadcrumb{display:flex;align-items:center;gap:.35rem;margin-bottom:1.5rem;font-size:.78rem;color:var(--g400)}
.breadcrumb a{color:var(--maroon-lt);transition:color .15s}
.breadcrumb a:hover{color:var(--maroon)}
.breadcrumb span{color:var(--g300)}

/* ── FLASH MESSAGE ── */
.flash{padding:.85rem 1.1rem;border-radius:var(--radius);margin-bottom:1.25rem;display:flex;align-items:flex-start;gap:.65rem;font-size:.84rem;font-weight:500}
.flash-success{background:var(--green-bg);border:1px solid rgba(22,163,74,.25);color:#15803D}
.flash-error{background:var(--red-bg);border:1px solid rgba(220,38,38,.25);color:#B91C1C}
.flash-icon{font-size:1rem;flex-shrink:0;margin-top:.05rem}

/* ── BUTTONS ── */
.btn{display:inline-flex;align-items:center;gap:.35rem;padding:.55rem 1.1rem;border-radius:8px;font-size:.82rem;font-weight:600;border:none;cursor:pointer;transition:all .2s;text-decoration:none;white-space:nowrap}
.btn-primary{background:var(--maroon-dk);color:#fff}.btn-primary:hover{background:var(--maroon)}
.btn-secondary{background:var(--g100);color:var(--g600);border:1px solid var(--g200)}.btn-secondary:hover{background:var(--g200)}
.btn-success{background:var(--green-bg);color:var(--green);border:1px solid rgba(22,163,74,.2)}.btn-success:hover{background:#BBF7D0}
.btn-info{background:var(--blue-bg);color:var(--blue);border:1px solid rgba(37,99,235,.2)}.btn-info:hover{background:#BFDBFE}
.btn-danger{background:var(--red-bg);color:var(--red);border:1px solid rgba(220,38,38,.2)}.btn-danger:hover{background:#FECACA}
.btn-sm{padding:.38rem .75rem;font-size:.76rem}
.btn:disabled{opacity:.55;cursor:not-allowed}

/* ── FORM ELEMENTS ── */
.fg{display:flex;flex-direction:column;gap:.3rem;margin-bottom:.9rem}
.fg2{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
.fg2 .full{grid-column:span 2}
.flbl{font-size:.7rem;font-weight:600;color:var(--g600);letter-spacing:.04em}
.flbl .req{color:var(--red);margin-left:2px}
.fi{padding:.6rem .85rem;border:1.5px solid var(--g200);border-radius:8px;font-size:.85rem;color:var(--g800);background:var(--g50);outline:none;transition:all .2s;width:100%}
.fi:focus{border-color:var(--maroon-lt);background:#fff;box-shadow:0 0 0 3px rgba(155,38,38,.07)}
.fi.err{border-color:var(--red) !important}
.fi::placeholder{color:var(--g300)}
.ferr{font-size:.68rem;color:var(--red);margin-top:.15rem}
.fhint{font-size:.68rem;color:var(--g400);margin-top:.15rem}

/* ── BADGES ── */
.badge{display:inline-flex;align-items:center;padding:.15rem .6rem;border-radius:100px;font-family:var(--font-m);font-size:.62rem;font-weight:500;letter-spacing:.04em}
.b-aktif{background:var(--green-bg);color:var(--green)}
.b-alumni{background:var(--g100);color:var(--g600)}
.b-mutasi{background:var(--red-bg);color:var(--red)}
.b-dikeluarkan{background:#1E1B4B;color:#818CF8}
.b-l{background:var(--blue-bg);color:var(--blue)}
.b-p{background:var(--orange-bg);color:var(--orange)}
.b-mipa{background:#F0FDF4;color:var(--green)}
.b-ips{background:#EFF6FF;color:var(--blue)}
.b-bahasa{background:#FFF7ED;color:var(--orange)}

/* ── CARD ── */
.card{background:#fff;border:1px solid var(--g200);border-radius:var(--radius);padding:1.5rem}
.card-title{font-family:var(--font-h);font-size:1.1rem;font-weight:700;color:var(--maroon-dk);margin-bottom:1.25rem}

/* ── TABLE ── */
.tbl-wrap{background:#fff;border:1px solid var(--g200);border-radius:var(--radius);overflow:hidden}
.tbl-bar{display:flex;align-items:center;justify-content:space-between;padding:.85rem 1.1rem;border-bottom:1px solid var(--g200);background:var(--g50);gap:.5rem;flex-wrap:wrap}
.tbl-bar-title{font-weight:700;font-size:.87rem;color:var(--g800)}
.tbl-bar-count{font-family:var(--font-m);font-size:.65rem;color:var(--g400);letter-spacing:.06em}
.tbl{width:100%;border-collapse:collapse}
.tbl th{padding:.65rem .9rem;text-align:left;font-family:var(--font-m);font-size:.6rem;letter-spacing:.08em;text-transform:uppercase;color:var(--g400);background:var(--g50);border-bottom:1px solid var(--g200);white-space:nowrap}
.tbl th a{color:inherit;display:inline-flex;align-items:center;gap:.25rem}
.tbl th a:hover{color:var(--maroon)}
.tbl th.sorted a{color:var(--maroon)}
.tbl td{padding:.78rem .9rem;font-size:.82rem;border-bottom:1px solid var(--g100);vertical-align:middle}
.tbl tr:last-child td{border-bottom:none}
.tbl tr:hover td{background:rgba(155,38,38,.02)}
.td-mono{font-family:var(--font-m);font-size:.76rem;color:var(--g600)}
.td-bold{font-weight:600;color:var(--maroon-dk)}
.acts{display:flex;gap:.3rem}
.actbtn{width:28px;height:28px;border-radius:6px;border:1px solid var(--g200);background:var(--g50);display:flex;align-items:center;justify-content:center;font-size:.72rem;cursor:pointer;transition:all .15s;text-decoration:none}
.actbtn:hover.view{background:var(--green-bg);border-color:var(--green);color:var(--green)}
.actbtn:hover.edit{background:var(--blue-bg);border-color:var(--blue);color:var(--blue)}
.actbtn:hover.del{background:var(--red-bg);border-color:var(--red);color:var(--red)}

/* ── FOTO UPLOAD ── */
.foto-upload-wrap{display:flex;flex-direction:column;gap:.6rem}
.foto-upload-wrap.drag-over .foto-preview-box{border-color:var(--maroon-lt);background:rgba(155,38,38,.04)}
.foto-preview-box{width:100%;max-width:160px;aspect-ratio:1/1;border-radius:10px;border:2px dashed var(--g200);background:var(--g50);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.4rem;cursor:pointer;transition:all .2s;position:relative;overflow:hidden}
.foto-preview-box:hover{border-color:var(--maroon-lt);background:rgba(155,38,38,.03)}
.foto-preview-box:not(.foto-empty){border-style:solid;border-color:var(--g200)}
.foto-empty-icon{font-size:2rem;opacity:.35}
.foto-empty-txt{font-size:.7rem;color:var(--g400);text-align:center;padding:0 .5rem}
.foto-preview-img{width:100%;height:100%;object-fit:cover;object-position:top center;border-radius:8px}
.foto-preview-overlay{position:absolute;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:flex-end;justify-content:center;opacity:0;transition:opacity .2s;padding-bottom:.5rem}
.foto-preview-box:hover .foto-preview-overlay{opacity:1}
.foto-change-hint{font-size:.65rem;color:#fff;font-weight:600;letter-spacing:.04em}
.foto-actions{display:flex;align-items:center;gap:.75rem;flex-wrap:wrap}
.foto-hapus-label{display:flex;align-items:center;gap:.3rem;font-size:.74rem;color:var(--red);cursor:pointer}
.foto-file-info{font-size:.72rem;color:var(--green);font-family:var(--font-m);background:var(--green-bg);padding:.35rem .65rem;border-radius:6px}

/* ── PAGINATION ── */
.pgbar{display:flex;align-items:center;justify-content:space-between;padding:.75rem 1.1rem;background:#fff;border:1px solid var(--g200);border-radius:var(--radius);flex-wrap:wrap;gap:.5rem;margin-top:.75rem}
.pgbar nav{display:flex;gap:.3rem;flex-wrap:wrap;align-items:center}
/* Override Laravel default pagination — nomor halaman */
.pgbar nav span[aria-current],
.pgbar nav a{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:30px;padding:0 .45rem;border-radius:6px;border:1px solid var(--g200);background:#fff;color:var(--g600);font-size:.78rem;font-weight:600;cursor:pointer;transition:all .15s}
.pgbar nav a:hover{border-color:var(--maroon-lt);color:var(--maroon)}
.pgbar nav span[aria-current="page"] span{background:var(--maroon-dk);border-color:var(--maroon-dk);color:#fff;min-width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:6px}
/* Tombol prev ‹ dan next › — lebih kecil & subtle */
.pgbar nav a[rel="prev"],
.pgbar nav a[rel="next"]{min-width:24px;height:24px;padding:0 .25rem;font-size:.68rem;color:var(--g400);border-color:var(--g200)}
.pgbar nav a[rel="prev"]:hover,
.pgbar nav a[rel="next"]:hover{color:var(--maroon);border-color:var(--maroon-lt);background:rgba(155,38,38,.04)}
/* Disabled prev/next */
.pgbar nav span:first-child span,
.pgbar nav span:last-child span{min-width:24px;height:24px;padding:0 .25rem;font-size:.68rem;color:var(--g300);background:transparent;border:none;cursor:not-allowed}
.pg-info-txt{font-size:.76rem;color:var(--g400)}
</style>
@stack('head')
</head>
<body>

<nav class="topbar">
  <div class="topbar-l">
    <div class="emblem">1</div>
    <div>
      <div class="topbar-title">Data Siswa — SMANSA</div>
      <div class="topbar-sub">SMA NEGERI 1 BANDAR LAMPUNG</div>
    </div>
  </div>
  <div class="topbar-r">
    <div class="user-pill">
      <div class="user-ava">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div class="user-name">{{ auth()->user()->name }}</div>
      <div class="user-role">[{{ auth()->user()->role }}]</div>
    </div>
    <a href="{{ route('website') }}" class="topbar-btn">🏫 Ke Website</a>
    <form method="POST" action="{{ route('logout') }}" style="margin:0">
      @csrf
      <button type="submit" class="topbar-btn">🚪 Logout</button>
    </form>
  </div>
</nav>

<div class="page">
  @yield('content')
</div>

@stack('scripts')
</body>
</html>
