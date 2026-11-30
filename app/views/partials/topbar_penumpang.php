<?php
/**
 * Partial: Topbar Penumpang
 * Parameter:
 * - $breadcrumb: string | array (e.g. ['Perjalanan', 'Pesan Perjalanan'] atau 'Riwayat')
 * - $lokasi: string (default: 'Jakarta Selatan')
 */
$breadcrumb = $breadcrumb ?? 'Pesan Perjalanan';
$lokasi     = $lokasi ?? 'Jakarta Selatan';
?>
<header class="topbar-penumpang">
    <div class="topbar__breadcrumb">
        <?php if (is_array($breadcrumb)): ?>
            <?php foreach ($breadcrumb as $i => $b): ?>
                <?php if ($i > 0): ?><span class="sep">/</span><?php endif; ?>
                <span class="<?= $i === count($breadcrumb) - 1 ? 'curr' : '' ?>"><?= e($b) ?></span>
            <?php endforeach; ?>
        <?php else: ?>
            <span><?= e($breadcrumb) ?></span>
        <?php endif; ?>
    </div>

    <div class="topbar__right">
        <!-- Lokasi -->
        <div class="topbar__location">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
            <span id="topbar-location-name"><?= e($lokasi) ?></span>
        </div>

        <!-- Notifikasi -->
        <button type="button" class="topbar__bell" title="Notifikasi" aria-label="Notifikasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span class="topbar__bell-dot"></span>
        </button>
    </div>
</header>
