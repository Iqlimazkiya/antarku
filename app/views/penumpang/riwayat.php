<?php

$h     = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ambil = function (array $r, array $kunci, $def = null) { foreach ($kunci as $k) if (isset($r[$k]) && $r[$k] !== '') return $r[$k]; return $def; };
$link  = fn(string $p) => function_exists('url') ? url($p) : (defined('BASE_URL') ? BASE_URL : '') . '/' . ltrim($p, '/');
$uang  = fn($n) => function_exists('rupiah') ? rupiah((int) $n) : 'Rp' . number_format((int) $n, 0, ',', '.');
$aset  = fn(string $p) => function_exists('asset') ? asset($p) : $link('assets/' . ltrim($p, '/'));
$KUNCI_TGL   = ['waktu_jemput', 'dibuat_pada', 'waktu_pesan', 'dibuat', 'created_at', 'tgl_pesanan'];
$KUNCI_HARGA = ['harga_final', 'tarif_final', 'harga_sepakat', 'harga_disepakati', 'nominal', 'tarif', 'total', 'tawaran_awal'];
$SUMBER_KAPASITAS = 'kendaraan'; $TIPE_DARI_DB = true;
$kap = $tipeDb = [];
$ids = array_values(array_filter(array_map(fn($r) => (int) ($r['id_pesanan'] ?? 0), $daftar ?? [])));
if ($ids && class_exists('Model')) {
    try {
        $db = new class extends Model { public function ambilSemua(string $s, array $p): array { return $this->all($s, $p); } };
        $kol = $SUMBER_KAPASITAS === 'layanan' ? 'COALESCE(l.kapasitas, k.kapasitas)' : 'COALESCE(k.kapasitas, l.kapasitas)';
        foreach ($db->ambilSemua("SELECT p.id_pesanan, $kol AS kap, k.merek_model AS tipe FROM pesanan p
            JOIN jenis_layanan l ON l.id_layanan = p.id_layanan LEFT JOIN kendaraan k ON k.id_kendaraan = p.id_kendaraan
            WHERE p.id_pesanan IN (" . implode(',', array_fill(0, count($ids), '?')) . ")", $ids) as $x) {
            $kap[(int) $x['id_pesanan']] = (int) $x['kap']; $tipeDb[(int) $x['id_pesanan']] = (string) ($x['tipe'] ?? '');
        }
    } catch (Throwable $e) {}
}
$hari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']; $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$namaUser = $namaUser ?? ($_SESSION['nama'] ?? $_SESSION['nama_lengkap'] ?? 'Penumpang'); $lokasi = $lokasi ?? 'Jakarta Selatan';
$svg = fn(string $i, int $s = 18) => "<svg viewBox=\"0 0 24 24\" width=\"$s\" height=\"$s\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.8\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\">$i</svg>";
$ikon = [
    'home'  => $svg('<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>'), 'pesan' => $svg('<path d="M5 16l1.6-5.2A2 2 0 0 1 8.5 9.4h7a2 2 0 0 1 1.9 1.4L19 16"/><rect x="3" y="16" width="18" height="4" rx="1.5"/>'),
    'clock' => $svg('<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'), 'help'  => $svg('<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7"/><circle cx="12" cy="17" r=".6"/>'),
    'car'   => $svg('<path d="M5 17H3v-5l2-5h12l3 5h1v5h-2"/><circle cx="7.5" cy="17" r="1.8"/><circle cx="16.5" cy="17" r="1.8"/><path d="M9.5 17h5M3 12h18"/>'), 'bell'  => $svg('<path d="M6 9a6 6 0 1 1 12 0c0 6 2 7 2 7H4s2-1 2-7"/><path d="M10 20a2 2 0 0 0 4 0"/>'),
    'shield'   => $svg('<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>', 16), 'orang'    => $svg('<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.2a3 3 0 0 1 0 5.6M18 14.4c1.8.8 3 2.6 3 5.6"/>', 20),
    'kalender' => $svg('<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>', 16), 'chevron'  => $svg('<path d="M6 9l6 6 6-6"/>', 16),
];
$menu = [['Beranda', 'penumpang', 'home'], ['Pesan perjalanan', 'penumpang/pesan', 'pesan'], ['Riwayat', 'penumpang/riwayat', 'clock'], ['Bantuan', 'penumpang/bantuan', 'help']];
$aktif = $_GET['filter'] ?? ($filter ?? 'semua');
if (!in_array($aktif, ['semua', 'selesai', 'dibatalkan', 'berlangsung'], true)) $aktif = 'semua';
$tglOk  = fn($v) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $v) ? $v : '';
$dari = $tglOk($_GET['dari'] ?? ''); $sampai = $tglOk($_GET['sampai'] ?? '');
$rows = array_values(array_filter($daftar ?? [], function ($r) use ($aktif, $dari, $sampai, $ambil, $KUNCI_TGL) {
    if ($aktif === 'berlangsung' && in_array($r['status'] ?? '', ['selesai', 'dibatalkan'], true)) return false;
    $w = $ambil($r, $KUNCI_TGL);
    $d = $w ? date('Y-m-d', strtotime($w)) : null;
    return !($d && (($dari && $d < $dari) || ($sampai && $d > $sampai)));
}));
$qs    = fn(string $f) => '?' . http_build_query(array_filter(['filter' => $f, 'dari' => $dari, 'sampai' => $sampai]));
$badge = fn(string $s) => $s === 'selesai' ? ['Selesai', 'selesai'] : ($s === 'dibatalkan' ? ['Dibatalkan', 'batal'] : ['Berlangsung', 'jalan']);
$bln   = fn($w) => $bulan[(int) date('n', strtotime($w))];
$tglDesktop = fn($w) => !$w ? '' : $hari[(int) date('w', strtotime($w))] . ', ' . date('j', strtotime($w)) . ' ' . $bln($w) . ' ' . date('Y', strtotime($w)) . ' · ' . date('H.i', strtotime($w));
$tglMobile  = fn($w) => !$w ? '' : (date('Y-m-d', strtotime($w)) === date('Y-m-d') ? 'Hari ini' : date('j', strtotime($w)) . ' ' . $bln($w) . ' ' . date('Y', strtotime($w))) . ', ' . date('H:i', strtotime($w));
$pendek = fn($v) => date('j', strtotime($v)) . ' ' . $bln($v);
$labelRentang = ($dari || $sampai) ? ($dari ? $pendek($dari) : '…') . ' – ' . ($sampai ? $pendek($sampai) : '…') : 'Pilih Rentang Tanggal';
$detail = fn($r) => $h($link('penumpang/pesanan/' . (int) $r['id_pesanan'])); $rute = fn($r) => $h($r['jemput_nama'] ?? '') . ' → ' . $h($r['tujuan_nama'] ?? '');
?>
<div class="rwy-shell">
    <aside class="rwy-side">
        <a class="rwy-logo" href="<?= $h($link('penumpang')) ?>"><img src="<?= $h($aset('img/logo.png')) ?>" alt="ANTARKU — Perjalanan Lebih Dekat"></a>
        <div class="rwy-side__judul">PENUMPANG</div><nav class="rwy-side__menu">
            <?php foreach ($menu as [$nama, $url, $ic]): ?><a href="<?= $h($link($url)) ?>" class="<?= $ic === 'clock' ? 'on' : '' ?>"><?= $ikon[$ic] ?><span><?= $h($nama) ?></span></a><?php endforeach; ?>
        </nav>
        <div class="rwy-side__bawah">
            <div class="rwy-aman"><strong><?= $ikon['shield'] ?> Aman di setiap jalan</strong><p>Bantuan selalu tersedia selama perjalananmu.</p></div>
            <div class="rwy-user"><strong><?= $h($namaUser) ?></strong><small>Akun Penumpang</small></div>
        </div>
    </aside>
    <header class="rwy-top"><span>Riwayat</span><span class="rwy-top__lokasi" id="rwy-lokasi"><?= $h($lokasi) ?></span><span class="rwy-top__bell"><?= $ikon['bell'] ?></span></header>
    <div class="rwy-main"><div class="rwy">
        <section class="rwy-desktop">
            <h1>Riwayat</h1>
            <p class="rwy-sub">Lihat dan kelola seluruh riwayat perjalananmu di ANTARKU.</p>
            <div class="rwy-toolbar">
                <div class="rwy-pills">
                    <?php foreach (['semua' => 'Semua', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan', 'berlangsung' => 'Berlangsung'] as $k => $lbl): ?><a href="<?= $h($qs($k)) ?>" class="rwy-pill <?= $aktif === $k ? 'rwy-pill--aktif' : '' ?>"><?= $lbl ?></a><?php endforeach; ?>
                </div>
                <details class="rwy-range" <?= ($dari || $sampai) ? 'open' : '' ?>>
                    <summary><?= $ikon['kalender'] ?><span><?= $h($labelRentang) ?></span><?= $ikon['chevron'] ?></summary>
                    <form method="get" class="rwy-range__pop">
                        <input type="hidden" name="filter" value="<?= $h($aktif) ?>">
                        <label>Dari <input type="date" name="dari" value="<?= $h($dari) ?>"></label>
                        <label>Sampai <input type="date" name="sampai" value="<?= $h($sampai) ?>"></label>
                        <div class="rwy-range__aksi"><a href="<?= $h('?' . http_build_query(['filter' => $aktif])) ?>">Reset</a><button type="submit">Terapkan</button></div>
                    </form>
                </details>
            </div>
            <div class="rwy-daftar">
                <?php if (!$rows): ?><div class="rwy-kosong">Belum ada perjalanan untuk filter ini.</div><?php endif; ?>
                <?php foreach ($rows as $r):
                    [$lbl, $kls] = $badge($r['status'] ?? '');
                    $id    = (int) ($r['id_pesanan'] ?? 0);
                    $tipe  = $ambil($r, ['tipe_kendaraan', 'jenis_kendaraan', 'tipe', 'tipe_mobil', 'jenis', 'kendaraan', 'model']);
                    $kursi = $ambil($r, ['kapasitas', 'kapasitas_penumpang', 'jumlah_penumpang', 'jumlah_kursi', 'kursi', 'jumlah_orang', 'penumpang']);
                    if ($kursi === null) foreach ($r as $kl => $nl) if (preg_match('/kapasitas|kursi|seat|orang/i', (string) $kl) && is_numeric($nl) && (int) $nl > 0) { $kursi = $nl; break; }
                    $kursi = $kursi ?? ($kap[$id] ?? null);
                    if ($tipe === null && $TIPE_DARI_DB) $tipe = ($tipeDb[$id] ?? '') ?: null;
                    $tipe = $tipe ?? 'MPV';
                ?>
                    <article class="rwy-baris <?= $kls === 'jalan' ? 'rwy-baris--jalan' : '' ?>">
                        <div class="rwy-ikon"><?= $ikon['car'] ?></div>
                        <div class="rwy-rute"><small><?= $h($tglDesktop($ambil($r, $KUNCI_TGL))) ?></small><strong><?= $rute($r) ?></strong></div>
                        <div class="rwy-info">
                            <span class="rwy-info__ikon"><?= $ikon['orang'] ?></span>
                            <div><strong><?= $h($tipe) ?></strong><?php if ($kursi): ?><small><?= (int) $kursi ?> Orang</small><?php endif; ?></div>
                        </div>
                        <span class="rwy-badge rwy-badge--<?= $kls ?>"><?= $lbl ?></span>
                        <a class="rwy-detail <?= $kls === 'jalan' ? 'rwy-detail--pill' : '' ?>" href="<?= $detail($r) ?>">Lihat Detail →</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="rwy-mobile">
            <div class="rwy-ringkas"><small>PERJALANAN BULAN INI</small><strong><?= (int) ($bulanIni ?? 0) ?> perjalanan</strong></div>
            <nav class="rwy-mfilter">
                <?php foreach (['semua' => 'Semua', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $lbl): ?><a href="<?= $h($qs($k)) ?>" class="<?= $aktif === $k ? 'aktif' : '' ?>"><?= $lbl ?></a><?php endforeach; ?>
            </nav>
            <div class="rwy-mdaftar">
                <?php if (!$rows): ?><div class="rwy-kosong">Belum ada perjalanan.</div><?php endif; ?>
                <?php foreach ($rows as $r):
                    [$lbl, $kls] = $badge($r['status'] ?? '');
                    $batal = ($r['status'] ?? '') === 'dibatalkan';
                    $info  = $ambil($r, ['nama_layanan', 'layanan'], 'ANTARKU Car') . ' · ' . (($r['metode_pembayaran'] ?? 'tunai') === 'non_tunai' ? 'Non-tunai' : 'Tunai');
                ?>
                    <a class="rwy-kartu" href="<?= $detail($r) ?>">
                        <div class="rwy-kartu__atas"><span class="rwy-badge rwy-badge--<?= $kls ?>"><?= $lbl ?></span><small><?= $h($tglMobile($ambil($r, $KUNCI_TGL))) ?></small></div>
                        <strong class="rwy-kartu__rute"><?= $rute($r) ?></strong>
                        <div class="rwy-kartu__bawah"><small><?= $batal ? 'Tidak dikenakan biaya' : $h($info) ?></small><strong><?= $uang($batal ? 0 : $ambil($r, $KUNCI_HARGA, 0)) ?></strong></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </div></div>
</div>
<style>
.rwy-shell, .rwy { --hj:#0f7a47; --hjt:#0a3f2c; --hjm:#e6f4ec; --bl:#1a73b8; --blm:#dff0fc; --mr:#c62828; --mrm:#fde4e4; --tk:#1d2b25; --rd:#6b7a73; --lt:#f4f6f5; --gr:#e3e8e5; --by:0 1px 3px rgba(16,40,28,.08), 0 2px 8px rgba(16,40,28,.04); color:var(--tk); }
.rwy-shell *, .rwy-shell *::before, .rwy-shell *::after { box-sizing:border-box; } :where(.rwy-shell) a { color:inherit; text-decoration:none; } .rwy small { color:var(--rd); font-size:11px; } .rwy h1 { margin:0; }
.rwy-side, .rwy-top, .rwy-desktop { display:none; } .rwy-badge { display:inline-block; padding:4px 14px; border-radius:999px; font-size:10px; font-weight:600; white-space:nowrap; }
.rwy-badge--selesai { background:var(--hjm); color:var(--hj); } .rwy-badge--batal { background:var(--mrm); color:var(--mr); } .rwy-badge--jalan { background:var(--blm); color:var(--bl); border:1px solid #b6dbf3; }
.rwy-kosong { padding:40px 16px; text-align:center; color:var(--rd); background:#fff; border-radius:14px; } .rwy { container-type:inline-size; container-name:rwy; }
@container rwy (min-width:760px) { .rwy-desktop { display:block; } .rwy-mobile { display:none; } }
@supports not (container-type:inline-size) { @media (min-width:1100px) { .rwy-desktop { display:block; } .rwy-mobile { display:none; } } }
@media (min-width:1100px) {
    .bottom-nav { display:none !important; }
    .rwy-shell { position:fixed; inset:0; z-index:1000; display:grid; grid-template-columns:230px minmax(0,1fr); grid-template-rows:58px minmax(0,1fr); background:var(--lt); }
    .rwy-side { display:flex; flex-direction:column; grid-row:1 / span 2; grid-column:1; background:#fff; border-right:1px solid var(--gr); padding:22px 16px; overflow-y:auto; }
    .rwy-top { display:flex; align-items:center; grid-column:2; grid-row:1; padding:0 32px; background:#fff; border-bottom:1px solid var(--gr); font-size:12px; }
    .rwy-top__lokasi { margin-left:auto; margin-right:28px; font-weight:600; } .rwy-top__bell { color:var(--hj); display:grid; place-items:center; }
    .rwy-main { grid-column:2; grid-row:2; overflow-y:auto; overscroll-behavior:contain; padding:32px 32px 48px; }
    .rwy-logo { display:block; margin:0 4px 28px; } .rwy-logo img { height:42px; width:auto; display:block; }
    .rwy-side__judul { font-size:10px; letter-spacing:.6px; font-weight:600; color:var(--rd); margin:0 8px 12px; }
    .rwy-side__menu { display:flex; flex-direction:column; gap:6px; } .rwy-side__menu svg { flex:none; } .rwy-side__menu a { display:flex; align-items:center; gap:12px; padding:12px 14px; border-radius:10px; font-size:12px; font-weight:500; color:#3d4b45; }
    .rwy-side__menu a:hover { background:var(--lt); } .rwy-side__menu a.on { background:var(--hjm); color:var(--hj); font-weight:700; }
    .rwy-side__bawah { margin-top:auto; display:flex; flex-direction:column; gap:22px; }
    .rwy-aman { background:var(--hjm); border-radius:12px; padding:14px; color:var(--hj); }
    .rwy-aman strong { display:flex; align-items:center; gap:8px; font-size:11px; font-weight:700; margin-bottom:6px; }
    .rwy-aman p { margin:0; font-size:10px; line-height:1.5; color:#4a6b5b; }
    .rwy-user { padding:0 6px; } .rwy-user strong { display:block; font-size:12px; font-weight:700; } .rwy-user small { font-size:10px; }
}
.rwy-desktop h1 { font-size:24px; font-weight:700; } .rwy-sub { font-size:11px; color:var(--rd); margin:8px 0 22px; }
.rwy-toolbar { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px; } .rwy-pills { display:flex; gap:12px; flex-wrap:wrap; }
.rwy-pill { padding:9px 24px; border:1.5px solid var(--hj); border-radius:999px; font-size:11px; font-weight:600; color:var(--hj); background:#fff; box-shadow:var(--by); }
.rwy-pill:hover { background:var(--hjm); } .rwy-pill--aktif, .rwy-pill--aktif:hover { background:var(--hj); color:#fff; }
.rwy-range { position:relative; } .rwy-range summary { list-style:none; cursor:pointer; display:flex; align-items:center; gap:10px; min-width:200px; background:#fff; border:1px solid var(--gr); border-radius:10px; padding:9px 12px; font-size:11px; color:var(--rd); box-shadow:var(--by); }
.rwy-range summary::-webkit-details-marker { display:none; } .rwy-range summary span { flex:1; } .rwy-range summary svg:first-child { color:var(--hj); } .rwy-range[open] summary { border-color:var(--hj); color:var(--tk); }
.rwy-range__pop { position:absolute; right:0; top:calc(100% + 6px); z-index:20; width:260px; display:flex; flex-direction:column; gap:10px; background:#fff; border:1px solid var(--gr); border-radius:12px; padding:14px; box-shadow:0 8px 24px rgba(16,40,28,.12); }
.rwy-range__pop label { display:flex; flex-direction:column; gap:4px; font-size:11px; font-weight:600; }
.rwy-range__pop input[type=date] { border:1px solid var(--gr); border-radius:8px; padding:7px 8px; font:inherit; font-weight:400; color:var(--tk); }
.rwy-range__aksi { display:flex; justify-content:space-between; align-items:center; font-size:11px; } .rwy-range__aksi a { color:var(--rd); }
.rwy-range__aksi button { border:0; background:var(--hj); color:#fff; border-radius:8px; padding:7px 14px; font:inherit; font-weight:600; cursor:pointer; }
.rwy-daftar { display:flex; flex-direction:column; gap:10px; } .rwy-baris { display:grid; grid-template-columns:56px minmax(0,1fr) 150px 130px 130px; align-items:center; gap:12px; background:#fff; border:1px solid transparent; border-radius:12px; padding:12px 18px; box-shadow:var(--by); }
.rwy-baris:hover { border-color:var(--gr); } .rwy-baris--jalan { background:#e3f1fc; border-color:#bfdff5; }
.rwy-ikon { width:34px; height:28px; background:#eef2f0; border-radius:8px; display:grid; place-items:center; justify-self:center; } .rwy-baris--jalan .rwy-ikon { background:transparent; }
.rwy-rute { display:flex; flex-direction:column; gap:3px; min-width:0; } .rwy-rute strong { font-size:12px; color:var(--hj); font-weight:700; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.rwy-info { display:flex; align-items:center; gap:12px; } .rwy-info__ikon { color:var(--hj); display:grid; }
.rwy-info > div { display:flex; flex-direction:column; font-size:10px; line-height:1.3; } .rwy-info strong { font-weight:600; } .rwy-info small { font-size:10px; } .rwy-baris > .rwy-badge { justify-self:center; }
.rwy-detail { font-size:10px; color:var(--rd); justify-self:end; white-space:nowrap; } .rwy-detail:hover { color:var(--hj); }
.rwy-detail--pill { background:#fff; color:var(--tk); padding:6px 16px; border-radius:999px; box-shadow:var(--by); }
.rwy-ringkas { background:var(--hjt); color:#fff; border-radius:16px; padding:18px 20px; display:flex; flex-direction:column; gap:8px; }
.rwy-ringkas small { color:#b9d8c8; font-size:10px; letter-spacing:.4px; } .rwy-ringkas strong { font-size:24px; font-weight:700; } .rwy-mfilter { display:flex; gap:18px; padding:18px 0 12px; } .rwy-mfilter a { font-size:13px; font-weight:600; color:var(--hj); padding-bottom:4px; border-bottom:2px solid transparent; } .rwy-mfilter a.aktif { border-bottom-color:var(--hj); }
.rwy-mdaftar { display:flex; flex-direction:column; gap:12px; } .rwy-kartu { display:flex; flex-direction:column; gap:12px; background:#fff; border-radius:14px; padding:16px; box-shadow:var(--by); }
.rwy-kartu__atas { display:flex; justify-content:space-between; align-items:center; } .rwy-kartu__rute { font-size:14px; font-weight:600; line-height:1.35; } .rwy-kartu__bawah { display:flex; justify-content:space-between; align-items:baseline; gap:8px; } .rwy-kartu__bawah strong { font-size:15px; }
.rwy-shell a:focus-visible, .rwy-shell button:focus-visible, .rwy-shell summary:focus-visible { outline:2px solid var(--hj); outline-offset:2px; }
</style>
<script>(() => { 
    const el = document.getElementById('rwy-lokasi'), set = n => { if (n && el) { el.textContent = n; try { localStorage.setItem('rwy_lokasi3', n); } catch (e) {} } };
    const P = { AC:'Aceh', SU:'Sumatera Utara', SB:'Sumatera Barat', RI:'Riau', KR:'Kepulauan Riau', JA:'Jambi', SS:'Sumatera Selatan', BB:'Kepulauan Bangka Belitung', BE:'Bengkulu', LA:'Lampung', JK:'DKI Jakarta', BT:'Banten', JB:'Jawa Barat', JT:'Jawa Tengah', YO:'DI Yogyakarta', JI:'Jawa Timur', BA:'Bali', NB:'Nusa Tenggara Barat', NT:'Nusa Tenggara Timur', KB:'Kalimantan Barat', KT:'Kalimantan Tengah', KS:'Kalimantan Selatan', KI:'Kalimantan Timur', KU:'Kalimantan Utara', SA:'Sulawesi Utara', ST:'Sulawesi Tengah', SN:'Sulawesi Selatan', SG:'Sulawesi Tenggara', GO:'Gorontalo', SR:'Sulawesi Barat', MA:'Maluku', MU:'Maluku Utara', PA:'Papua', PB:'Papua Barat', PS:'Papua Selatan', PT:'Papua Tengah', PE:'Papua Pegunungan', PD:'Papua Barat Daya' };
    const nama = a => [(a.city || a.county || a.state_district || '').replace(/^(Kecamatan|Kabupaten|Kota) /, ''), P[(a['ISO3166-2-lvl4'] || '').replace('ID-', '')] || a.state].filter(Boolean).join(', ');
    const rev = (lat, lon) => fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&zoom=10&accept-language=id&lat=${lat}&lon=${lon}`).then(r => r.json()).then(d => set(nama(d.address || {})));
    const viaIp = () => fetch('https://ipwho.is/').then(r => r.json()).then(d => d.success && rev(d.latitude, d.longitude)).catch(() => {});
    try { set(localStorage.getItem('rwy_lokasi3')); } catch (e) {}
    if (!navigator.geolocation) return viaIp();
    navigator.geolocation.getCurrentPosition(p => rev(p.coords.latitude, p.coords.longitude).catch(viaIp), viaIp, { maximumAge: 300000, timeout: 8000 });
})();</script>