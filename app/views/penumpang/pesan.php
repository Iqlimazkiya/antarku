<?php
$layout = 'blank';

$namaUser = $_SESSION['nama'] ?? 'Penumpang';

// Data layanan dari DB (utama), fallback aman jika null
$layanan = $l ?? [];
$tarifDasar  = (int)($layanan['tarif_dasar']       ?? 5000);
$tarifMinKm  = (int)($layanan['tarif_per_km_min']  ?? 3000);
$tarifMaksKm = (int)($layanan['tarif_per_km_maks'] ?? 5000);
$namaLayanan = $layanan['nama'] ?? 'Layanan';

// Pusat peta default: Jakarta Selatan
$mapData = array_merge([
    'center'      => [-6.2088, 106.8456],
    'zoom'        => 14,
    'interactive' => true,
], $mapData ?? []);

// Tambahkan driver online ke data peta (dari DB, sudah difilter lat/lng tidak null)
$mapData['drivers'] = $drivers ?? [];

$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>

<div class="psn-shell">

    <!-- SIDEBAR -->
    <?php partial('sidebar_penumpang', ['active' => 'pesan', 'namaUser' => $namaUser]); ?>

    <!-- TOPBAR -->
    <?php partial('topbar_penumpang', ['breadcrumb' => ['Perjalanan', 'Pesan Perjalanan']]); ?>

    <!-- KONTEN UTAMA -->
    <main class="psn-main">
        <div class="psn-container">

            <!-- Judul -->
            <div class="psn-header">
                <h1>Pesan Perjalanan</h1>
                <p>Lengkap detail perjalananmu untuk mencari driver yang tersedia.</p>
            </div>

            <!-- Flash pesan -->
            <?php if ($m = flash('error')): ?>
                <div class="psn-alert psn-alert--error"><?= $h($m) ?></div>
            <?php endif ?>
            <?php if ($m = flash('ok')): ?>
                <div class="psn-alert psn-alert--ok"><?= $h($m) ?></div>
            <?php endif ?>

            <!-- Grid 2 kolom -->
            <div class="psn-grid">

                <!-- ===== KOLOM KIRI: FORM ===== -->
                <div class="psn-form-card">
                    <form id="formPesan"
                          method="post"
                          action="<?= url('penumpang/pesan') ?>"
                          data-min-tawaran="<?= $tarifDasar ?>">
                        <?= csrf_field() ?>

                        <!-- 1. Toggle Sekali Jalan / Pulang-Pergi -->
                        <div class="psn-trip-type">
                            <button type="button" class="psn-type-btn is-active" id="btn-sekali">
                                <svg viewBox="0 0 24 24" class="btn-ic"><path d="M5 17h14M12 3l-7 9h5v9h4v-9h5z"/></svg>
                                Sekali Jalan
                            </button>
                            <button type="button" class="psn-type-btn" id="btn-pp">
                                <svg viewBox="0 0 24 24" class="btn-ic"><path d="M7 16V4m0 0L3 8m4-4 4 4m6 4v12m0 0 4-4m-4 4-4-4"/></svg>
                                Pulang-Pergi
                            </button>
                            <input type="hidden" name="tipe_perjalanan" id="tipe_perjalanan" value="sekali_jalan">
                        </div>

                        <!-- 2. Lokasi Jemput -->
                        <div class="psn-field-wrapper">
                            <span class="psn-pin hollow"></span>
                            <div class="psn-field-box" id="box-jemput">
                                <label class="psn-field-lbl" for="jemput_nama">Lokasi Jemput</label>
                                <input type="text" id="jemput_nama" name="jemput_nama"
                                       class="psn-field-inp" autocomplete="off"
                                       placeholder="Cari atau ketuk peta...">
                                <ul class="ac-list" id="ac-jemput" hidden></ul>
                            </div>
                            <button type="button" class="psn-field-act" id="btnLokasiku" title="Gunakan posisi saya">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/></svg>
                            </button>
                        </div>
                        <input type="hidden" id="jemput_lat" name="jemput_lat" value="">
                        <input type="hidden" id="jemput_lng" name="jemput_lng" value="">

                        <!-- 3. Lokasi Tujuan -->
                        <div class="psn-field-wrapper">
                            <span class="psn-pin solid"></span>
                            <div class="psn-field-box" id="box-tujuan">
                                <label class="psn-field-lbl" for="tujuan_nama">Tujuan</label>
                                <input type="text" id="tujuan_nama" name="tujuan_nama"
                                       class="psn-field-inp" autocomplete="off"
                                       placeholder="Cari atau ketuk peta...">
                                <ul class="ac-list" id="ac-tujuan" hidden></ul>
                            </div>
                            <button type="button" class="psn-field-act" id="btnPetaTujuan" title="Pilih di peta">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2"/></svg>
                            </button>
                        </div>
                        <input type="hidden" id="tujuan_lat" name="tujuan_lat" value="">
                        <input type="hidden" id="tujuan_lng" name="tujuan_lng" value="">

                        <!-- 4. Tanggal & Waktu -->
                        <div class="psn-datetime-row">
                            <div class="psn-dt-box" id="box-tgl" onclick="document.getElementById('inp-tgl').showPicker?.() ?? document.getElementById('inp-tgl').focus()">
                                <div class="psn-dt-top">
                                    <svg viewBox="0 0 24 24" class="psn-dt-ic"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    <span class="psn-dt-lbl">Tanggal</span>
                                </div>
                                <div class="psn-dt-val">
                                    <span id="lbl-tgl">Hari ini</span>
                                    <svg viewBox="0 0 24 24" class="psn-caret"><polyline points="6 9 12 15 18 9"/></svg>
                                </div>
                                <input type="date" id="inp-tgl" name="tgl_perjalanan"
                                       value="<?= date('Y-m-d') ?>" class="psn-dt-inp">
                            </div>
                            <div class="psn-dt-box" id="box-waktu">
                                <div class="psn-dt-top">
                                    <svg viewBox="0 0 24 24" class="psn-dt-ic"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <span class="psn-dt-lbl">Waktu</span>
                                </div>
                                <div class="psn-dt-val">
                                    <span id="lbl-waktu">Sekarang</span>
                                    <svg viewBox="0 0 24 24" class="psn-caret"><polyline points="6 9 12 15 18 9"/></svg>
                                </div>
                                <select id="inp-waktu" name="waktu_berangkat" class="psn-dt-inp"
                                        onchange="document.getElementById('lbl-waktu').textContent = this.options[this.selectedIndex].text">
                                    <option value="sekarang">Sekarang</option>
                                    <option value="15menit">15 Menit lagi</option>
                                    <option value="30menit">30 Menit lagi</option>
                                    <option value="1jam">1 Jam lagi</option>
                                </select>
                            </div>
                        </div>

                        <!-- 5. Jenis Kendaraan (dari data layanan DB) -->
                        <div class="psn-veh-section">
                            <div class="psn-sec-title">
                                <svg viewBox="0 0 24 24" class="psn-sec-ic"><path d="M5 16l1.6-5.2A2 2 0 0 1 8.5 9.4h7a2 2 0 0 1 1.9 1.4L19 16"/><rect x="3" y="16" width="18" height="4" rx="1.5"/></svg>
                                Jenis Kendaraan
                            </div>
                            <div class="psn-veh-grid" id="vehGrid">
                                <?php
                                $kendaraanList = [
                                    ['key' => 'mpv',     'label' => 'MPV',     'sub' => '1-6 Penumpang'],
                                    ['key' => 'suv',     'label' => 'SUV',     'sub' => '1-6 Penumpang'],
                                    ['key' => 'minibus', 'label' => 'Minibus', 'sub' => '7-14 Penumpang'],
                                    ['key' => 'bus',     'label' => 'Bus',     'sub' => '+15 Penumpang'],
                                ];
                                foreach ($kendaraanList as $i => $k): ?>
                                <div class="psn-veh-card <?= $i === 0 ? 'is-active' : '' ?>"
                                     data-jenis="<?= $k['key'] ?>"
                                     onclick="pilihKendaraan(this)">
                                    <span class="psn-radio"></span>
                                    <div>
                                        <strong><?= $k['label'] ?></strong>
                                        <small><?= $k['sub'] ?></small>
                                    </div>
                                </div>
                                <?php endforeach ?>
                            </div>
                            <input type="hidden" name="jenis_kendaraan" id="jenis_kendaraan" value="mpv">
                        </div>

                        <!-- 6. Ringkasan rute & rekomendasi tarif -->
                        <div class="psn-summary">
                            <span class="psn-route-info" id="ringkas">Pilih lokasi jemput dan tujuan</span>
                            <span class="psn-fare-rekom" id="rekom">—</span>
                        </div>

                        <!-- 7. Input Tawaran Harga (visible, wajib diisi) -->
                        <div class="psn-tawaran-row">
                            <label for="inp-tawaran" class="psn-tawaran-lbl">
                                Tawaran Harga
                                <small>Min. <?= rupiah($tarifDasar) ?></small>
                            </label>
                            <div class="psn-tawaran-box">
                                <span class="psn-rp">Rp</span>
                                <input type="text" id="inp-tawaran" class="psn-tawaran-inp"
                                       placeholder="0" inputmode="numeric" autocomplete="off">
                                <input type="hidden" id="tawaran" name="tawaran" value="">
                            </div>
                        </div>

                        <!-- Input hidden tambahan -->
                        <input type="hidden" id="jarak_km" name="jarak_km" value="0">
                        <input type="hidden" id="estimasi_menit" name="estimasi_menit" value="0">
                        <input type="hidden" id="metode" name="metode" value="tunai">

                        <!-- 8. Tombol Cari Driver -->
                        <button type="submit" class="psn-submit" id="btnCari" disabled>
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            Cari Driver
                        </button>
                    </form>
                </div><!-- /psn-form-card -->

                <!-- ===== KOLOM KANAN: PETA ===== -->
                <div class="psn-map-card">
                    <!-- Chip lokasi -->
                    <div class="psn-map-chip">
                        <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span id="chipLokasi">Jakarta Selatan &amp; sekitarnya</span>
                    </div>
                    <!-- Kontrol peta custom -->
                    <div class="psn-map-ctrl">
                        <button type="button" onclick="window.AK&&AK.map.zoomIn()" title="Perbesar">+</button>
                        <button type="button" onclick="window.AK&&AK.map.zoomOut()" title="Perkecil">−</button>
                        <button type="button" id="btnLocate" title="Lokasi saya">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"/><line x1="12" y1="2" x2="12" y2="5"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="2" y1="12" x2="5" y2="12"/><line x1="19" y1="12" x2="22" y2="12"/></svg>
                        </button>
                    </div>
                    <!-- Container Leaflet -->
                    <div id="map" data-map='<?= $h(json_encode($mapData)) ?>'></div>
                    <!-- Chip rute mengambang -->
                    <div class="route-chip" id="routeChip" hidden></div>
                </div>

            </div><!-- /psn-grid -->
        </div><!-- /psn-container -->
    </main>

</div><!-- /psn-shell -->

<!-- ======================================================
     CSS — satu <style> terpadu, hanya di halaman ini
     ====================================================== -->
<style>
/* ---- Reset & Token ---- */
:root{
    --g:#007a53; --gd:#005c3e; --gl:#eaf5ee; --mint:#edf6f0;
    --td:#111827; --tm:#6b7280; --tl:#9ca3af;
    --bo:#e5e7eb; --bg:#f8fafc; --wh:#fff;
    --r1:22px; --r2:14px; --r3:10px;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Plus Jakarta Sans','Inter',system-ui,sans-serif;background:var(--bg);color:var(--td);min-height:100vh;}

/* ---- Shell grid ---- */
.psn-shell{display:grid;grid-template-columns:240px 1fr;grid-template-rows:64px 1fr;min-height:100vh;}
.sidebar-penumpang{grid-column:1;grid-row:1/span 2;}
.topbar-penumpang{grid-column:2;grid-row:1;}
.psn-main{grid-column:2;grid-row:2;padding:32px 36px 48px;overflow-y:auto;}
.psn-container{max-width:1400px;margin:0 auto;}

/* ---- Header ---- */
.psn-header{margin-bottom:24px;}
.psn-header h1{font-size:28px;font-weight:800;letter-spacing:-.5px;}
.psn-header p{font-size:14px;color:var(--tm);margin-top:4px;}

/* ---- Alert ---- */
.psn-alert{padding:12px 16px;border-radius:var(--r3);margin-bottom:16px;font-size:14px;font-weight:600;}
.psn-alert--error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}
.psn-alert--ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;}

/* ---- Grid 2 kolom ---- */
.psn-grid{display:grid;grid-template-columns:460px minmax(0,1fr);gap:24px;align-items:start;}

/* ---- Form Card ---- */
.psn-form-card{background:var(--wh);border-radius:var(--r1);padding:26px 28px;border:1px solid rgba(0,0,0,.04);box-shadow:0 4px 20px rgba(0,0,0,.03);}

/* ---- Toggle Sekali/PP ---- */
.psn-trip-type{display:flex;gap:12px;margin-bottom:20px;}
.psn-type-btn{flex:1;height:44px;border-radius:30px;font-family:inherit;font-size:13.5px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:7px;cursor:pointer;border:1.5px solid var(--g);background:var(--wh);color:var(--g);transition:.18s;}
.psn-type-btn.is-active{background:var(--g);color:var(--wh);box-shadow:0 4px 10px rgba(0,122,83,.2);}
.btn-ic{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;}

/* ---- Input Lokasi ---- */
.psn-field-wrapper{display:flex;align-items:center;gap:12px;margin-bottom:14px;position:relative;}
.psn-pin{width:14px;height:14px;border-radius:50%;flex-shrink:0;}
.psn-pin.hollow{border:3.5px solid var(--g);background:var(--wh);}
.psn-pin.solid{background:var(--g);}
.psn-field-box{flex:1;border:1.5px solid var(--g);border-radius:var(--r2);padding:8px 14px;background:var(--wh);position:relative;transition:.2s;}
.psn-field-box:focus-within{box-shadow:0 0 0 3px rgba(0,122,83,.12);}
.psn-field-box.is-active{border-color:var(--g);box-shadow:0 0 0 3px rgba(0,122,83,.12);}
.psn-field-lbl{display:block;font-size:10.5px;font-weight:600;color:var(--tm);margin-bottom:2px;}
.psn-field-inp{width:100%;border:none;outline:none;font-family:inherit;font-size:14.5px;font-weight:700;color:var(--td);background:transparent;}
.psn-field-inp::placeholder{color:var(--tl);font-weight:400;}
.psn-field-act{width:38px;height:38px;border:1px solid var(--bo);background:#fdfefe;border-radius:10px;color:var(--tm);display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;transition:.15s;}
.psn-field-act:hover{color:var(--g);border-color:var(--g);}
.psn-field-act svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;}

/* ---- Autocomplete ---- */
.ac-list{position:absolute;top:calc(100% + 4px);left:0;right:0;background:var(--wh);border:1px solid var(--bo);border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.1);z-index:200;list-style:none;max-height:200px;overflow-y:auto;padding:4px 0;}
.ac-list li{padding:10px 14px;font-size:13px;cursor:pointer;border-bottom:1px solid #f3f4f6;}
.ac-list li:last-child{border-bottom:none;}
.ac-list li:hover{background:var(--gl);color:var(--g);}
.ac-list .kosong{color:var(--tm);cursor:default;}

/* ---- Tanggal & Waktu ---- */
.psn-datetime-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;}
.psn-dt-box{border:1.5px solid var(--g);border-radius:var(--r2);padding:8px 12px;background:var(--wh);position:relative;cursor:pointer;}
.psn-dt-top{display:flex;align-items:center;gap:6px;margin-bottom:3px;}
.psn-dt-ic{width:14px;height:14px;fill:none;stroke:var(--g);stroke-width:2;}
.psn-dt-lbl{font-size:10.5px;font-weight:600;color:var(--tm);}
.psn-dt-val{display:flex;align-items:center;justify-content:space-between;font-size:13px;font-weight:700;}
.psn-caret{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:2;}
.psn-dt-inp{position:absolute;inset:0;opacity:0;width:100%;height:100%;cursor:pointer;}

/* ---- Jenis Kendaraan ---- */
.psn-veh-section{margin-bottom:16px;}
.psn-sec-title{display:flex;align-items:center;gap:8px;font-size:14px;font-weight:700;color:var(--g);margin-bottom:12px;}
.psn-sec-ic{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;}
.psn-veh-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.psn-veh-card{border:1.5px solid var(--bo);border-radius:var(--r2);padding:12px 14px;display:flex;align-items:center;gap:10px;cursor:pointer;background:var(--wh);transition:.15s;}
.psn-veh-card:hover{border-color:var(--g);}
.psn-veh-card.is-active{border-color:var(--g);background:var(--gl);}
.psn-radio{width:16px;height:16px;border-radius:50%;border:1.5px solid var(--bo);flex-shrink:0;background:var(--wh);position:relative;}
.psn-veh-card.is-active .psn-radio{border-color:var(--g);background:var(--g);box-shadow:inset 0 0 0 3px var(--wh);}
.psn-veh-card strong{display:block;font-size:13.5px;font-weight:700;}
.psn-veh-card small{font-size:11px;color:var(--tm);}

/* ---- Ringkasan ---- */
.psn-summary{background:var(--bg);border-radius:var(--r3);padding:10px 14px;margin-bottom:16px;display:flex;justify-content:space-between;font-size:12px;font-weight:600;color:var(--tm);}
.psn-fare-rekom{color:var(--g);}

/* ---- Tawaran ---- */
.psn-tawaran-row{margin-bottom:18px;}
.psn-tawaran-lbl{display:flex;justify-content:space-between;font-size:13px;font-weight:600;color:var(--td);margin-bottom:6px;}
.psn-tawaran-lbl small{color:var(--tm);font-weight:400;}
.psn-tawaran-box{display:flex;align-items:center;gap:0;border:1.5px solid var(--g);border-radius:var(--r2);overflow:hidden;background:var(--wh);}
.psn-tawaran-box:focus-within{box-shadow:0 0 0 3px rgba(0,122,83,.12);}
.psn-rp{padding:0 12px;font-size:14px;font-weight:700;color:var(--g);background:var(--gl);border-right:1.5px solid var(--g);height:48px;display:flex;align-items:center;}
.psn-tawaran-inp{flex:1;border:none;outline:none;padding:0 14px;font-family:inherit;font-size:16px;font-weight:700;color:var(--td);background:transparent;height:48px;}

/* ---- Submit ---- */
.psn-submit{width:100%;height:50px;background:var(--g);color:var(--wh);border:none;border-radius:var(--r2);font-family:inherit;font-size:15px;font-weight:700;display:flex;align-items:center;justify-content:center;gap:10px;cursor:pointer;box-shadow:0 4px 12px rgba(0,122,83,.25);transition:.2s;}
.psn-submit:hover:not(:disabled){background:var(--gd);transform:translateY(-1px);box-shadow:0 6px 16px rgba(0,122,83,.3);}
.psn-submit:disabled{background:#9ca3af;box-shadow:none;cursor:not-allowed;transform:none;}
.psn-submit svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2.5;stroke-linecap:round;}

/* ---- Peta ---- */
.psn-map-card{background:#edf3ef;border-radius:var(--r1);position:relative;overflow:hidden;min-height:600px;border:1px solid rgba(0,0,0,.05);}
#map{width:100%;height:100%;min-height:600px;z-index:1;}
.psn-map-chip{position:absolute;top:16px;left:16px;background:var(--wh);padding:8px 16px;border-radius:30px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;box-shadow:0 4px 14px rgba(0,0,0,.08);z-index:10;}
.psn-map-chip svg{width:16px;height:16px;fill:none;stroke:var(--g);stroke-width:2;}
.psn-map-ctrl{position:absolute;top:16px;right:16px;display:flex;flex-direction:column;gap:6px;z-index:10;}
.psn-map-ctrl button{width:34px;height:34px;background:var(--wh);border:none;border-radius:8px;box-shadow:0 3px 10px rgba(0,0,0,.1);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:#4b5563;cursor:pointer;transition:.15s;}
.psn-map-ctrl button:hover{background:#f9fafb;color:var(--g);}
.psn-map-ctrl svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;}
.route-chip{position:absolute;bottom:20px;left:50%;transform:translateX(-50%);background:var(--wh);padding:8px 20px;border-radius:30px;font-size:13px;font-weight:700;box-shadow:0 4px 14px rgba(0,0,0,.12);z-index:10;}

/* ---- Leaflet customisasi ---- */
.leaflet-container{background:#eaf1ed!important;}
.pin{width:20px;height:20px;border-radius:50%;border:3px solid var(--wh);box-shadow:0 2px 6px rgba(0,0,0,.2);}
.pin-jemput{background:var(--g);}
.pin-tujuan{background:#1d4ed8;}
.pin-driver,.pin-car{background:var(--wh);display:flex;align-items:center;justify-content:center;border-radius:50%;box-shadow:0 2px 6px rgba(0,0,0,.15);}

/* ---- Responsive ---- */
@media(max-width:1024px){
    .psn-shell{grid-template-columns:1fr;grid-template-rows:60px 1fr;}
    .sidebar-penumpang{display:none;}
    .topbar-penumpang,.psn-main{grid-column:1;}
    .psn-main{padding:20px;}
    .psn-grid{grid-template-columns:1fr;}
    .psn-map-card{min-height:380px;}
    #map{min-height:380px;}
}
</style>

<!-- ======================================================
     JS — logika interaktif halaman pesan
     Dijalankan SETELAH map.js & pesan.js sudah load
     ====================================================== -->
<script>
(function () {
    // --- Toggle Sekali Jalan / Pulang-Pergi ---
    document.getElementById('btn-sekali').addEventListener('click', function () {
        setTripType('sekali_jalan');
    });
    document.getElementById('btn-pp').addEventListener('click', function () {
        setTripType('pulang_pergi');
    });
    function setTripType(type) {
        document.getElementById('tipe_perjalanan').value = type;
        document.getElementById('btn-sekali').classList.toggle('is-active', type === 'sekali_jalan');
        document.getElementById('btn-pp').classList.toggle('is-active', type === 'pulang_pergi');
    }

    // --- Pilih kendaraan ---
    window.pilihKendaraan = function (el) {
        document.querySelectorAll('.psn-veh-card').forEach(function (c) {
            c.classList.remove('is-active');
        });
        el.classList.add('is-active');
        document.getElementById('jenis_kendaraan').value = el.dataset.jenis;
        updateRingkas();
    };

    // --- Tanggal: update label ---
    var inpTgl = document.getElementById('inp-tgl');
    if (inpTgl) {
        inpTgl.addEventListener('change', function () {
            var v = this.value;
            if (!v) return;
            var parts = v.split('-');
            var bln = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            document.getElementById('lbl-tgl').textContent =
                parseInt(parts[2]) + ' ' + bln[parseInt(parts[1])] + ' ' + parts[0];
        });
        // Set label awal
        inpTgl.dispatchEvent(new Event('change'));
    }

    // --- Input Tawaran: format ribuan ---
    var inpTawaran = document.getElementById('inp-tawaran');
    var hdnTawaran = document.getElementById('tawaran');
    var minTawaran = <?= $tarifDasar ?>;

    inpTawaran.addEventListener('input', function () {
        var raw = this.value.replace(/\D/g, '');
        var num = parseInt(raw, 10) || 0;
        this.value = num > 0 ? num.toLocaleString('id-ID') : '';
        hdnTawaran.value = num;
        perbaruiTombol();
    });

    // --- Update ringkasan rute ---
    function updateRingkas() {
        var jenis = document.getElementById('jenis_kendaraan').value;
        var km = parseFloat(document.getElementById('jarak_km').value) || 0;
        var mnt = parseInt(document.getElementById('estimasi_menit').value) || 0;
        var kapMap = {mpv:'1-6 pnp',suv:'1-6 pnp',minibus:'7-14 pnp',bus:'+15 pnp'};
        if (km > 0) {
            document.getElementById('ringkas').textContent =
                jenis.toUpperCase() + ' (' + (kapMap[jenis]||'') + ') · ' +
                km.toFixed(1).replace('.',',') + ' km · ±' + mnt + ' mnt';
        }
    }

    // --- Aktifkan / nonaktifkan tombol Cari Driver ---
    function perbaruiTombol() {
        // Butuh: jemput & tujuan terisi (lat/lng tidak kosong) + tawaran >= min
        var jLat  = document.getElementById('jemput_lat').value;
        var tLat  = document.getElementById('tujuan_lat').value;
        var tawar = parseInt(hdnTawaran.value || '0', 10);
        var ok    = jLat !== '' && tLat !== '' && tawar >= minTawaran;
        var btn   = document.getElementById('btnCari');
        btn.disabled = !ok;
        if (ok) {
            btn.innerHTML =
                '<svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2.5;stroke-linecap:round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>' +
                ' Cari Driver &nbsp;·&nbsp; ' + (window.AK && window.AK.rp ? window.AK.rp(tawar) : 'Rp'+tawar.toLocaleString('id-ID'));
        } else {
            btn.innerHTML =
                '<svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2.5;stroke-linecap:round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> Cari Driver';
        }
    }
    // Ekspos agar pesan.js bisa memanggil setelah rute dihitung
    window.perbaruiTombol = perbaruiTombol;

    // --- Tombol peta-tujuan: aktifkan mode pilih tujuan di peta ---
    document.getElementById('btnPetaTujuan').addEventListener('click', function () {
        if (window.AK && window.AK.state) {
            window.AK.state.aktif = 'tujuan';
        }
        document.getElementById('tujuan_nama').focus();
        document.getElementById('box-tujuan').classList.add('is-active');
    });

    // --- Tombol locate di peta sebelah kanan ---
    var btnLocate = document.getElementById('btnLocate');
    if (btnLocate) {
        btnLocate.addEventListener('click', function () {
            if (!navigator.geolocation) { alert('Geolocation tidak didukung.'); return; }
            navigator.geolocation.getCurrentPosition(function (p) {
                if (window.AK && window.AK.map) {
                    window.AK.map.setView([p.coords.latitude, p.coords.longitude], 15);
                }
            }, function () { alert('Tidak dapat mengakses lokasi.'); });
        });
    }

    // --- Driver online dari DB: tampilkan di peta setelah map siap ---
    var driversDB = <?= json_encode($drivers ?? []) ?>;

    function tampilkanDriverDB() {
        if (!window.AK || !window.AK.map || !window.L) return;
        var carIcon = window.L.divIcon({
            className: '',
            html: '<div class="pin-car" style="width:28px;height:28px;background:#fff;border-radius:50%;border:2px solid #007a53;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,.18);">' +
                  '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#007a53" stroke-width="2" stroke-linecap="round"><path d="M5 16l1.6-5.2A2 2 0 0 1 8.5 9.4h7a2 2 0 0 1 1.9 1.4L19 16"/><rect x="3" y="16" width="18" height="4" rx="1.5"/></svg></div>',
            iconSize: [28, 28],
            iconAnchor: [14, 14]
        });
        driversDB.forEach(function (d) {
            if (!d.lat || !d.lng) return;
            window.L.marker([parseFloat(d.lat), parseFloat(d.lng)], { icon: carIcon })
                .bindTooltip((d.nama || 'Driver') + (d.merek_model ? ' — ' + d.merek_model : ''), { permanent: false, direction: 'top' })
                .addTo(window.AK.map);
        });
    }

    // Tunggu map siap (map.js sudah assign window.AK)
    var tmr = setInterval(function () {
        if (window.AK && window.AK.map) {
            clearInterval(tmr);
            tampilkanDriverDB();
        }
    }, 200);

    // Ekspos perbaruiTombol agar bisa dipanggil dari pesan.js setelah rute dihitung
    // (pesan.js memanggil perbaruiTombol() secara internal lewat hitung())
    document.addEventListener('DOMContentLoaded', function () {
        perbaruiTombol();
    });
})();
</script>
