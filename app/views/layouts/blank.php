<?php
$map = $map ?? false;
$pesanFlash = [];
foreach (['ok', 'error'] as $k) {
    if ($m = flash($k)) {
        $pesanFlash[] = [$k, $m];
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Pesan Perjalanan') ?> · ANTARKU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="page-pesan" data-base="<?= e(url('')) ?>">
    <?= $content ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script src="<?= asset('js/map.js') ?>"></script>
    <script src="<?= asset('js/pesan.js') ?>"></script>
    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
