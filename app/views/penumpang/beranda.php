<?php if ($aktif): ?>
    <a class="banner" href="<?= url('penumpang/pesanan/' . $aktif['id_pesanan']) ?>">
        <span><strong>Perjalanan aktif</strong> · <?= e(status_label($aktif['status'])) ?></span><span>Lanjutkan →</span>
    </a>
<?php endif ?>
<span class="chip">ANTARKU CAR</span>
<h2 class="h2">Nyaman sampai tujuan.</h2>
<p class="muted">Mobil 4 kursi, tarif bisa kamu tentukan.</p>

<a class="where" href="<?= url('penumpang/pesan') ?>">
    <svg viewBox="0 0 24 24">
        <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z" />
        <circle cx="12" cy="10" r="2.5" />
    </svg>
    <span>Mau ke mana?</span><span class="arrow">→</span>
</a>

<?php if ($terakhir): ?>
    <div class="label">TUJUAN TERAKHIR</div>
    <div class="list">
        <?php foreach ($terakhir as $t): ?>
            <a class="list-item" href="<?= url('penumpang/pesan') . '?' . http_build_query(['nama' => $t['tujuan_nama'], 'lat' => $t['tujuan_lat'], 'lng' => $t['tujuan_lng']]) ?>">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                </svg>
                <div><strong><?= e($t['tujuan_nama']) ?></strong><small><?= e(tanggal($t['terakhir'])) ?></small></div>
            </a>
        <?php endforeach ?>
    </div>
<?php endif ?>
<a class="btn btn-primary btn-block" href="<?= url('penumpang/pesan') ?>">Pesan perjalanan</a>