<?php $label = ['hari' => 'HARI INI', 'minggu' => 'MINGGU INI', 'bulan' => 'BULAN INI'][$periode]; ?>
<div class="stat-dark"><small>PENGHASILAN <?= $label ?></small>
    <strong class="big"><?= rupiah($r['total']) ?></strong><small><?= (int)$r['jumlah'] ?> perjalanan selesai</small>
</div>
<div class="tabs">
    <?php foreach (['hari' => 'Hari ini', 'minggu' => 'Minggu ini', 'bulan' => 'Bulan ini'] as $k => $v): ?>
        <a class="<?= $periode === $k ? 'on' : '' ?>" href="<?= url('driver/riwayat') ?>?periode=<?= $k ?>"><?= $v ?></a>
    <?php endforeach ?>
</div>
<?php if (!$r['daftar']): ?><p class="muted center">Belum ada perjalanan pada periode ini.</p><?php endif ?>
<?php foreach ($r['daftar'] as $x): ?>
    <a class="card trip" href="<?= url('driver/pesanan/' . $x['id_pesanan']) ?>">
        <div class="trip-head"><span class="chip">Selesai</span><small><?= e(tanggal($x['selesai_pada'])) ?></small></div>
        <div class="trip-foot"><strong><?= e($x['nama_penumpang']) ?></strong><strong class="ok"><?= rupiah($x['harga_disepakati']) ?></strong></div>
        <small><?= e($x['jemput_nama']) ?> → <?= e($x['tujuan_nama']) ?></small>
    </a>
<?php endforeach ?>