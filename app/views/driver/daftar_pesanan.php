<?php if ($aktif): ?>
  <a class="banner" href="<?= url('driver/pesanan/' . $aktif['id_pesanan']) ?>">
    <span><strong>Perjalanan berlangsung</strong> · <?= e(status_label($aktif['status'])) ?></span><span>Buka →</span>
  </a>
<?php endif ?>
<?php if (!$drv['status_online']): ?>
  <h2 class="h2">Kamu sedang offline</h2>
  <p class="muted">Aktifkan status online di Beranda untuk melihat pesanan masuk.</p>
  <a class="btn btn-primary btn-block" href="<?= url('driver') ?>">Ke Beranda</a>
<?php elseif (!$buka): ?>
  <div class="searching">
    <div class="spinner"></div>
    <h2 class="h2">Menunggu pesanan…</h2>
    <p class="muted">Daftar ini diperbarui otomatis saat ada pesanan baru.</p>
  </div>
<?php else: foreach ($buka as $b): partial('kartu_pesanan', ['b' => $b]);
  endforeach;
endif ?>