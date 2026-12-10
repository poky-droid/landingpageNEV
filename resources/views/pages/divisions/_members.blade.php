{{-- Grid anggota divisi (dipakai Sysadmin, Cyber Security, Networking). Data: $anggota dari AnggotaController --}}
<div class="team-grid">
  @forelse ($anggota as $item)
    <div class="member-card">
      <div class="member-circle-wrap">
        @if ($item->foto_url)
          <img loading="lazy" decoding="async" src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="member-avatar-img"
               onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
          <div class="member-initials-fallback" style="display: none;">
            <span class="member-initials-text">{{ $item->inisial }}<span class="dot">.</span></span>
          </div>
        @else
          <div class="member-initials-fallback">
            <span class="member-initials-text">{{ $item->inisial }}<span class="dot">.</span></span>
          </div>
        @endif
      </div>

      <div class="member-name">{{ $item->nama }}</div>
      <div class="member-role">{{ $item->jabatan?->urutan === 1 ? 'Head of Network Evolution' : 'Staff' }}</div>
      <span class="nev-tag">Active</span>
    </div>
  @empty
    <p class="member-empty" style="grid-column: 1 / -1; text-align: center; color: var(--nev-muted); padding: 32px 0; margin: 0;">
      The member list for this division is being updated.
    </p>
  @endforelse
</div>

<style>
/* Lingkaran inisial/foto: latar surface-2 + border 1px line agar bentuknya terlihat di light & dark */
.team-grid .member-circle-wrap { background: var(--nev-surface-2); border: 1px solid var(--nev-line); box-sizing: border-box; }
.team-grid .member-initials-fallback { background: var(--nev-surface-2); }

/* Mobile (<=480px): 2 kolom, lingkaran inisial/foto ~64px, nama maks 2 baris. Desktop tidak berubah. */
@media (max-width: 480px) {
  .team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .team-grid .member-card { padding: 20px 14px; }
  .team-grid .member-circle-wrap { width: 64px; height: 64px; margin: 0 0 14px; box-shadow: none; }
  .team-grid .member-initials-text { font-size: 22px; }
  .team-grid .member-initials-text .dot { font-size: 24px; }
  .team-grid .member-name {
    font-size: .875rem; line-height: 1.3; margin-bottom: 4px; overflow-wrap: anywhere;
    display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2; overflow: hidden;
  }
  .team-grid .member-role {
    font-size: .75rem; margin-bottom: 12px;
    display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2; overflow: hidden;
  }
}
</style>
