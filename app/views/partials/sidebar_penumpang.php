<?php
/**
 * Partial: Sidebar Penumpang
 * Parameter:
 * - $active: 'beranda' | 'pesan' | 'riwayat' | 'bantuan' (default: 'beranda')
 * - $namaUser: string (opsional, default dari session)
 */
$active   = $active ?? 'beranda';
$namaUser = $namaUser ?? ($_SESSION['nama'] ?? $_SESSION['nama_lengkap'] ?? 'Nadia Putri');
$roleUser = 'Akun Penumpang';
?>
<aside class="sidebar-penumpang">
    <!-- Logo Antarku -->
    <a class="sidebar__logo" href="<?= url('penumpang') ?>" title="ANTARKU">
        <img src="<?= asset('img/logo.png') ?>" alt="ANTARKU — Perjalanan Lebih Dekat">
    </a>

    <div class="sidebar__label">PENUMPANG</div>

    <!-- Menu Navigasi -->
    <nav class="sidebar__nav">
        <a href="<?= url('penumpang') ?>" class="sidebar__item <?= $active === 'beranda' ? 'is-active' : '' ?>">
            <svg viewBox="0 0 24 24" class="sidebar__icon"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>
            <span>Beranda</span>
        </a>
        <a href="<?= url('penumpang/pesan') ?>" class="sidebar__item <?= $active === 'pesan' ? 'is-active' : '' ?>">
            <svg viewBox="0 0 24 24" class="sidebar__icon"><path d="M5 16l1.6-5.2A2 2 0 0 1 8.5 9.4h7a2 2 0 0 1 1.9 1.4L19 16"/><rect x="3" y="16" width="18" height="4" rx="1.5"/></svg>
            <span>Pesan perjalanan</span>
        </a>
        <a href="<?= url('penumpang/riwayat') ?>" class="sidebar__item <?= $active === 'riwayat' ? 'is-active' : '' ?>">
            <svg viewBox="0 0 24 24" class="sidebar__icon"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            <span>Riwayat</span>
        </a>
        <a href="<?= url('penumpang/bantuan') ?>" class="sidebar__item <?= $active === 'bantuan' ? 'is-active' : '' ?>">
            <svg viewBox="0 0 24 24" class="sidebar__icon"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"/><circle cx="12" cy="17" r=".6"/></svg>
            <span>Bantuan</span>
        </a>
    </nav>

    <!-- Bagian Bawah -->
    <div class="sidebar__bottom">
        <div class="sidebar__safety">
            <div class="sidebar__safety-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            </div>
            <strong>Aman di setiap jalan</strong>
            <p>Bantuan selalu tersedia selama perjalananmu.</p>
        </div>

        <div class="sidebar__profile">
            <strong><?= e($namaUser) ?></strong>
            <small><?= e($roleUser) ?></small>
        </div>
    </div>
</aside>
