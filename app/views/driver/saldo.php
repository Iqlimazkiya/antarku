<div class="stat-dark"><small>SALDO TERSEDIA</small><strong class="big"><?= rupiah($saldo) ?></strong></div>
<form method="post" action="<?= url('driver/saldo/tarik') ?>" class="stack"><?= csrf_field() ?>
    <label for="jumlah">Tarik saldo</label>
    <div class="money"><span>Rp</span><input id="jumlah" name="jumlah" inputmode="numeric" placeholder="0" autocomplete="off" required></div>
    <button class="btn btn-primary btn-block" <?= $saldo <= 0 ? 'disabled' : '' ?>>Ajukan penarikan</button>
</form>
<h3 class="h3">Mutasi terakhir</h3>
<?php if (!$mutasi): ?><p class="muted">Belum ada transaksi.</p><?php endif ?>
<div class="list">
    <?php foreach ($mutasi as $m): $plus = $m['jenis'] === 'pendapatan'; ?>
        <div class="list-item">
            <div><strong><?= ['pendapatan' => 'Pendapatan perjalanan', 'komisi' => 'Komisi ANTARKU', 'penarikan' => 'Penarikan saldo'][$m['jenis']] ?></strong>
                <small><?= e(tanggal($m['dibuat_pada'])) ?><?= $m['id_pesanan'] ? ' · Pesanan #' . (int)$m['id_pesanan'] : '' ?></small>
            </div>
            <strong class="<?= $plus ? 'ok' : 'neg' ?>"><?= $plus ? '+' : '−' ?><?= rupiah($m['jumlah']) ?></strong>
        </div>
    <?php endforeach ?>
</div>