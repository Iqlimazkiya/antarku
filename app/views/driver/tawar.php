<h2 class="h2">Tentukan penawaranmu</h2>
<p class="muted">Tawaran penumpang: <?= rupiah($tawaranPenumpang) ?></p>
<?php partial('rute', ['jemput' => $p['jemput_nama'], 'tujuan' => $p['tujuan_nama'], 'infoT' => angka($p['jarak_km']) . ' km']) ?>
<form method="post" action="<?= url('driver/pesanan/' . $p['id_pesanan'] . '/tawar') ?>" class="stack">
    <?= csrf_field() ?>
    <label for="nominal">Penawaranmu</label>
    <div class="money"><span>Rp</span><input id="nominal" name="nominal" inputmode="numeric" value="<?= (int)$tawaranPenumpang ?>" autocomplete="off" required data-label-target="#kirimBtn"></div>
    <p class="muted small">Pertimbangkan jarak dan kondisi lalu lintas.</p>
    <button class="btn btn-primary btn-block" id="kirimBtn" data-label="Kirim penawaran">Kirim penawaran</button>
    <a class="btn btn-outline btn-block" href="<?= url('driver/pesanan/' . $p['id_pesanan']) ?>">Kembali ke pesanan</a>
</form>