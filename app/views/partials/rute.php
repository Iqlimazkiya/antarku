<div class="route">
    <div class="route-row">
        <svg viewBox="0 0 24 24">
            <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" />
            <circle cx="12" cy="10" r="2.5" />
        </svg>
        <div><small>JEMPUT<?= !empty($infoJ) ? ' · ' . e($infoJ) : '' ?></small><strong><?= e($jemput) ?></strong></div>
    </div>
    <div class="route-down">↓</div>
    <div class="route-row">
        <div class="route-pad"></div>
        <div><small>TUJUAN<?= !empty($infoT) ? ' · ' . e($infoT) : '' ?></small><strong><?= e($tujuan) ?></strong></div>
    </div>
</div>