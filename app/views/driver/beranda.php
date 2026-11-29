<?php if ($aktif): ?>
    <a class="banner" href="<?= url('driver/pesanan/' . $aktif['id_pesanan']) ?>">
        <span><strong>Perjalanan berlangsung</strong> · <?= e(status_label($aktif['status'])) ?></span><span>Buka →</span>
    </a>
<?php endif ?>
<?php $on = (bool)$drv['status_online']; ?>
<form method="post" action="<?= url('driver/status') ?>" class="toggle-card <?= $on ? 'on' : '' ?> form-status"><?= csrf_field() ?>
    <input type="hidden" name="online" value="<?= $on ? 0 : 1 ?>"><input type="hidden" name="lat"><input type="hidden" name="lng">
    <div><strong><?= $on ? 'Kamu sedang online' : 'Kamu sedang offline' ?></strong>
        <small><?= $on ? 'Siap menerima pesanan' : 'Aktifkan untuk mulai menerima pesanan' ?></small>
    </div>
    <button class="switch <?= $on ? 'on' : '' ?>" aria-label="Ubah status online"><span></span></button>
</form>

<div class="stat-dark"><small>PENDAPATAN HARI INI</small>
    <div class="stat-row"><strong><?= rupiah($hariIni['total']) ?></strong><span><?= (int)$hariIni['jumlah'] ?> perjalanan</span></div>
</div>

<?php if (!$on): ?>
    <h2 class="h2">Ambil jeda, lanjut kapan saja.</h2>
    <p class="muted">Aktifkan status online untuk menemukan pesanan di area sekitarmu.</p>
    <form method="post" action="<?= url('driver/status') ?>" class="form-status"><?= csrf_field() ?>
        <input type="hidden" name="online" value="1"><input type="hidden" name="lat"><input type="hidden" name="lng">
        <button class="btn btn-primary btn-block">Mulai online</button>
    </form>
<?php else: ?>
    <h3 class="h3">Pesanan di sekitarmu</h3>
    <?php if (!$buka): ?><p class="muted">Belum ada pesanan masuk. Halaman ini diperbarui otomatis.</p><?php endif ?>
    <?php foreach (array_slice($buka, 0, 2) as $b): ?>
        <?php partial('kartu_pesanan', ['b' => $b]) ?>
    <?php endforeach ?>
    <a class="btn btn-primary btn-block" href="<?= url('driver/pesanan') ?>">Lihat pesanan masuk</a>
<?php endif ?>