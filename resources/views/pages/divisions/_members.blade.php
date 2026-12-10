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
      <div class="member-role">{{ $item->jurusan ?: ($item->jabatan?->nama_jabatan ?? 'Member') }}</div>
      <span class="nev-tag">Active</span>
    </div>
  @empty
    <p class="member-empty" style="grid-column: 1 / -1; text-align: center; color: var(--nev-muted); padding: 32px 0; margin: 0;">
      The member list for this division is being updated.
    </p>
  @endforelse
</div>
