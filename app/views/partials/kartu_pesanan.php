<a class="card order-card" href="<?= url('driver/pesanan/' . $b['id_pesanan']) ?>">
    <?php if ($b['jarak_jemput'] !== null): ?><span class="chip"><?= angka($b['jarak_jemput']) ?> km dari kamu</span><?php endif ?>
    <div class="order-top"><strong><?= e($b['nama_penumpang']) ?></strong><span class="price"><?= rupiah($b['tawaran_awal']) ?></span></div>
    <small><?= e($b['jemput_nama']) ?> → <?= e($b['tujuan_nama']) ?></small>
    <small class="muted"><?= angka($b['jarak_km']) ?> km · <?= e(bintang($b['rating'])) ?></small>
</a>