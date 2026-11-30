/* Halaman pemesanan: pilih jemput/tujuan (cari atau ketuk peta), rute, tarif otomatis */
(function () {
  if (!window.AK) return;

  var AK  = window.AK,
      map = AK.map,
      svc = AK.cfg.layanan || { dasar: 5000, min: 3000, maks: 5000 };

  var form      = document.getElementById("formPesan");
  var minTawar  = parseInt((form && form.dataset.minTawaran) || "5000", 10);

  function $el(id) { return document.getElementById(id); }

  // Simpan state titik
  var state = { jemput: null, tujuan: null, aktif: "jemput", pin: {} };
  // Ekspos agar kode lain bisa akses (mis. tombol peta-tujuan)
  AK.state = state;

  var NOM = "https://nominatim.openstreetmap.org/";

  /* ------------------------------------------------------------------ */
  /*  Helper: nilai tawaran dari input visible                           */
  /* ------------------------------------------------------------------ */
  function nilaiTawaran() {
    var raw = ($el("inp-tawaran") && $el("inp-tawaran").value) || "";
    return parseInt(raw.replace(/\D/g, ""), 10) || 0;
  }

  /* ------------------------------------------------------------------ */
  /*  Update tombol Cari Driver                                          */
  /* ------------------------------------------------------------------ */
  function perbaruiTombol() {
    var jLat  = $el("jemput_lat") ? $el("jemput_lat").value : "";
    var tLat  = $el("tujuan_lat") ? $el("tujuan_lat").value : "";
    var tawar = nilaiTawaran();
    var ok    = jLat !== "" && tLat !== "" && tawar >= minTawar;
    var btn   = $el("btnCari");
    if (!btn) return;
    btn.disabled = !ok;
    if (ok) {
      btn.innerHTML =
        '<svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2.5;stroke-linecap:round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>' +
        " Cari Driver &nbsp;·&nbsp; " + AK.rp(tawar);
    } else {
      btn.innerHTML =
        '<svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2.5;stroke-linecap:round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>' +
        " Cari Driver";
    }
  }
  // Ekspos global agar inline JS di pesan.php juga bisa pakai
  window.perbaruiTombol = perbaruiTombol;

  /* ------------------------------------------------------------------ */
  /*  Set titik (jemput atau tujuan)                                     */
  /* ------------------------------------------------------------------ */
  function singkat(nama) {
    return nama.split(",").slice(0, 2).join(",").trim();
  }

  function setTitik(jenis, lat, lng, nama) {
    state[jenis] = { lat: lat, lng: lng };
    if ($el(jenis + "_lat")) $el(jenis + "_lat").value = lat.toFixed(6);
    if ($el(jenis + "_lng")) $el(jenis + "_lng").value = lng.toFixed(6);
    if ($el(jenis + "_nama")) $el(jenis + "_nama").value = nama;

    // Hapus pin lama
    if (state.pin[jenis]) { map.removeLayer(state.pin[jenis]); }
    state.pin[jenis] = AK.pin([lat, lng], jenis === "jemput" ? "pin-jemput" : "pin-tujuan");

    // Setelah jemput diset, aktifkan input tujuan
    if (jenis === "jemput" && !state.tujuan) {
      state.aktif = "tujuan";
    }
    hitung();
  }

  /* ------------------------------------------------------------------ */
  /*  Hitung rute & tarif                                                */
  /* ------------------------------------------------------------------ */
  function hitung() {
    if (!(state.jemput && state.tujuan)) {
      var t = state.jemput || state.tujuan;
      if (t) map.setView([t.lat, t.lng], 15);
      perbaruiTombol();
      return;
    }
    AK.gambarRute(state.jemput, state.tujuan).then(function (r) {
      var km = r.km, mnt = r.menit;
      if ($el("jarak_km"))       $el("jarak_km").value       = km.toFixed(1);
      if ($el("estimasi_menit")) $el("estimasi_menit").value = mnt;

      var lo = Math.round((svc.dasar + km * svc.min)  / 1000) * 1000,
          hi = Math.round((svc.dasar + km * svc.maks) / 1000) * 1000;

      // Jenis kendaraan aktif
      var jenis = $el("jenis_kendaraan") ? $el("jenis_kendaraan").value.toUpperCase() : "";
      var kapMap = { MPV:"1-6 pnp", SUV:"1-6 pnp", MINIBUS:"7-14 pnp", BUS:"+15 pnp" };
      if ($el("ringkas")) {
        $el("ringkas").textContent =
          jenis + " (" + (kapMap[jenis] || "") + ") · " +
          km.toFixed(1).replace(".", ",") + " km · ±" + mnt + " mnt";
      }
      if ($el("rekom")) {
        $el("rekom").textContent = "Rekomendasi " + AK.rp(lo) + "–" + AK.rp(hi);
      }

      // Set tawaran otomatis jika input masih kosong
      var inpTawar = $el("inp-tawaran");
      var hdnTawar = $el("tawaran");
      if (inpTawar && hdnTawar && nilaiTawaran() === 0) {
        inpTawar.value = lo.toLocaleString("id-ID");
        hdnTawar.value = lo;
      }
      perbaruiTombol();
    });
  }

  /* ------------------------------------------------------------------ */
  /*  Reverse geocoding (koordinat → nama)                               */
  /* ------------------------------------------------------------------ */
  function balik(lat, lng) {
    return fetch(NOM + "reverse?format=jsonv2&zoom=17&lat=" + lat + "&lon=" + lng)
      .then(function (r) { return r.json(); })
      .then(function (j) { return j.display_name ? singkat(j.display_name) : "Titik di peta"; })
      .catch(function () { return "Titik di peta"; });
  }

  /* ------------------------------------------------------------------ */
  /*  Klik peta → isi titik aktif                                        */
  /* ------------------------------------------------------------------ */
  map.on("click", function (e) {
    var jenis = state.aktif;
    balik(e.latlng.lat, e.latlng.lng).then(function (nama) {
      setTitik(jenis, e.latlng.lat, e.latlng.lng, nama);
    });
  });

  /* ------------------------------------------------------------------ */
  /*  Autocomplete Nominatim                                             */
  /* ------------------------------------------------------------------ */
  ["jemput", "tujuan"].forEach(function (jenis) {
    var input = $el(jenis + "_nama");
    if (!input) return;
    var list  = input.parentNode.querySelector(".ac-list");
    var timer;

    input.addEventListener("focus", function () { state.aktif = jenis; });

    input.addEventListener("input", function () {
      state[jenis] = null;
      if ($el(jenis + "_lat")) $el(jenis + "_lat").value = "";
      if ($el(jenis + "_lng")) $el(jenis + "_lng").value = "";
      if (state.pin[jenis]) { map.removeLayer(state.pin[jenis]); state.pin[jenis] = null; }
      perbaruiTombol();
      clearTimeout(timer);
      var q = input.value.trim();
      if (q.length < 3) { if (list) list.hidden = true; return; }
      timer = setTimeout(function () {
        var b  = map.getBounds();
        var vb = [b.getWest(), b.getNorth(), b.getEast(), b.getSouth()].join(",");
        fetch(NOM + "search?format=jsonv2&limit=5&countrycodes=id&viewbox=" + vb + "&q=" + encodeURIComponent(q))
          .then(function (r) { return r.json(); })
          .then(function (hasil) {
            if (!list) return;
            list.innerHTML = "";
            if (!hasil.length) {
              list.innerHTML = '<li class="kosong">Tidak ditemukan. Coba ketuk peta.</li>';
            }
            hasil.forEach(function (h) {
              var li = document.createElement("li");
              li.textContent = h.display_name;
              li.addEventListener("mousedown", function (ev) {
                ev.preventDefault();
                list.hidden = true;
                setTitik(jenis, parseFloat(h.lat), parseFloat(h.lon), singkat(h.display_name));
              });
              list.appendChild(li);
            });
            list.hidden = false;
          })
          .catch(function () { if (list) list.hidden = true; });
      }, 500);
    });

    input.addEventListener("blur", function () {
      setTimeout(function () { if (list) list.hidden = true; }, 150);
    });
  });

  /* ------------------------------------------------------------------ */
  /*  Tombol "Gunakan Lokasi Saya"                                       */
  /* ------------------------------------------------------------------ */
  var btnLokasiku = $el("btnLokasiku");
  if (btnLokasiku) {
    btnLokasiku.addEventListener("click", function () {
      if (!navigator.geolocation) {
        alert("Peramban tidak mendukung geolocation.");
        return;
      }
      navigator.geolocation.getCurrentPosition(
        function (p) {
          balik(p.coords.latitude, p.coords.longitude).then(function (nama) {
            setTitik("jemput", p.coords.latitude, p.coords.longitude, nama);
          });
        },
        function () { alert("Lokasi tidak dapat diakses. Ketuk peta untuk memilih."); },
        { timeout: 8000 }
      );
    });
  }

  /* ------------------------------------------------------------------ */
  /*  Validasi form sebelum submit                                        */
  /* ------------------------------------------------------------------ */
  if (form) {
    form.addEventListener("submit", function (e) {
      var jLat = $el("jemput_lat") && $el("jemput_lat").value;
      var tLat = $el("tujuan_lat") && $el("tujuan_lat").value;
      if (!jLat || !tLat) {
        e.preventDefault();
        alert("Pilih lokasi jemput dan tujuan dari saran pencarian atau ketuk peta.");
        return;
      }
      var tawar = nilaiTawaran();
      if (tawar < minTawar) {
        e.preventDefault();
        alert("Tawaran minimal Rp" + minTawar.toLocaleString("id-ID") + ".");
        return;
      }
      // Pastikan hidden tawaran terupdate sebelum submit
      if ($el("tawaran")) $el("tawaran").value = tawar;
    });
  }

  /* ------------------------------------------------------------------ */
  /*  Listener tawaran input (dari luar, jika ada)                       */
  /* ------------------------------------------------------------------ */
  var inpTawar = $el("inp-tawaran");
  if (inpTawar) {
    inpTawar.addEventListener("input", function () {
      var raw = this.value.replace(/\D/g, "");
      var num = parseInt(raw, 10) || 0;
      this.value = num > 0 ? num.toLocaleString("id-ID") : "";
      if ($el("tawaran")) $el("tawaran").value = num;
      perbaruiTombol();
    });
  }

  /* ------------------------------------------------------------------ */
  /*  Prefill tujuan dari URL/controller (jika ada)                      */
  /* ------------------------------------------------------------------ */
  if (AK.cfg.prefillTujuan) {
    var t = AK.cfg.prefillTujuan;
    setTitik("tujuan", t.lat, t.lng, t.nama);
    state.aktif = "jemput";
  }

  // Init awal
  perbaruiTombol();
})();
