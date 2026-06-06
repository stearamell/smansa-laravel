{{-- Partial: satu baris detail --}}
<div style="background:var(--g50);border-radius:8px;padding:.65rem .9rem {{ isset($full) && $full ? ';grid-column:span 2' : '' }}">
  <div style="font-family:var(--font-m);font-size:.6rem;letter-spacing:.08em;color:var(--g400);text-transform:uppercase;margin-bottom:.18rem">
    {{ $label }}
  </div>
  <div style="font-size:.84rem;font-weight:600;color:var(--g800)">
    {{ $value ?? '—' }}
  </div>
</div>
