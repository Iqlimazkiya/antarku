/* Halaman pemesanan: pilih jemput/tujuan (cari atau ketuk peta), rute, dan rekomendasi tarif */
(function () {
  if (!window.AK) {
    return;
  }
  var AK = window.AK,
    map = AK.map,
    svc = AK.cfg.layanan;
  var form = document.getElementById("formPesan");
  var $ = function (id) {
    return document.getElementById(id);
  };
  var state = { jemput: null, tujuan: null, aktif: "jemput", pin: {} };
  var NOM = "https://nominatim.openstreetmap.org/";

  function tawaranNilai() {
    return parseInt(($("tawaran").value || "").replace(/\D/g, ""), 10) || 0;
  }
  function perbaruiTombol() {
    var ok =
      state.jemput &&
      state.tujuan &&
      tawaranNilai() >= parseInt(form.dataset.minTawaran, 10);
    var b = $("btnCari");
    b.disabled = !ok;
    b.textContent =
      "Cari driver" + (tawaranNilai() ? " · " + AK.rp(tawaranNilai()) : "");
  }
  function singkat(nama) {
    return nama.split(",").slice(0, 2).join(",").trim();
  }

  function setTitik(jenis, lat, lng, nama) {
    state[jenis] = { lat: lat, lng: lng };
    $(jenis + "_lat").value = lat.toFixed(6);
    $(jenis + "_lng").value = lng.toFixed(6);
    $(jenis + "_nama").value = nama;
    if (state.pin[jenis]) {
      map.removeLayer(state.pin[jenis]);
    }
    state.pin[jenis] = AK.pin(
      [lat, lng],
      jenis === "jemput" ? "pin-jemput" : "pin-tujuan",
    );
    if (jenis === "jemput" && !state.tujuan) {
      state.aktif = "tujuan";
    }
    hitung();
  }
  function hitung() {
    if (!(state.jemput && state.tujuan)) {
      var t = state.jemput || state.tujuan;
      if (t) {
        map.setView([t.lat, t.lng], 15);
      }
      perbaruiTombol();
      return;
    }
    AK.gambarRute(state.jemput, state.tujuan).then(function (r) {
      $("jarak_km").value = r.km.toFixed(1);
      $("estimasi_menit").value = r.menit;
      var lo = Math.round((svc.dasar + r.km * svc.min) / 1000) * 1000,
        hi = Math.round((svc.dasar + r.km * svc.maks) / 1000) * 1000;
      $("ringkas").textContent =
        "4 penumpang · " +
        r.km.toFixed(1).replace(".", ",") +
        " km · ±" +
        r.menit +
        " mnt";
      $("rekom").textContent = "Rekomendasi " + AK.rp(lo) + "–" + AK.rp(hi);
      if (!tawaranNilai()) {
        $("tawaran").value = lo.toLocaleString("id-ID");
      }
      perbaruiTombol();
    });
  }

  function balik(lat, lng) {
    return fetch(
      NOM + "reverse?format=jsonv2&zoom=17&lat=" + lat + "&lon=" + lng,
    )
      .then(function (r) {
        return r.json();
      })
      .then(function (j) {
        return j.display_name ? singkat(j.display_name) : "Titik di peta";
      })
      .catch(function () {
        return "Titik di peta";
      });
  }

  // Klik peta mengisi kolom yang sedang aktif
  map.on("click", function (e) {
    var jenis = state.aktif;
    balik(e.latlng.lat, e.latlng.lng).then(function (nama) {
      setTitik(jenis, e.latlng.lat, e.latlng.lng, nama);
    });
  });

  // Autocomplete Nominatim (OpenStreetMap)
  ["jemput", "tujuan"].forEach(function (jenis) {
    var input = $(jenis + "_nama"),
      list = input.parentNode.querySelector(".ac-list"),
      timer;
    input.addEventListener("focus", function () {
      state.aktif = jenis;
    });
    input.addEventListener("input", function () {
      state[jenis] = null;
      $(jenis + "_lat").value = "";
      $(jenis + "_lng").value = "";
      if (state.pin[jenis]) {
        map.removeLayer(state.pin[jenis]);
        state.pin[jenis] = null;
      }
      perbaruiTombol();
      clearTimeout(timer);
      var q = input.value.trim();
      if (q.length < 3) {
        list.hidden = true;
        return;
      }
      timer = setTimeout(function () {
        var b = map.getBounds();
        var vb = [b.getWest(), b.getNorth(), b.getEast(), b.getSouth()].join(
          ",",
        );
        fetch(
          NOM +
            "search?format=jsonv2&limit=5&countrycodes=id&viewbox=" +
            vb +
            "&q=" +
            encodeURIComponent(q),
        )
          .then(function (r) {
            return r.json();
          })
          .then(function (hasil) {
            list.innerHTML = "";
            if (!hasil.length) {
              list.innerHTML =
                '<li class="kosong">Tidak ditemukan. Coba ketuk peta.</li>';
            }
            hasil.forEach(function (h) {
              var li = document.createElement("li");
              li.textContent = h.display_name;
              li.addEventListener("mousedown", function (ev) {
                ev.preventDefault();
                list.hidden = true;
                setTitik(
                  jenis,
                  parseFloat(h.lat),
                  parseFloat(h.lon),
                  singkat(h.display_name),
                );
              });
              list.appendChild(li);
            });
            list.hidden = false;
          })
          .catch(function () {
            list.hidden = true;
          });
      }, 500);
    });
    input.addEventListener("blur", function () {
      setTimeout(function () {
        list.hidden = true;
      }, 150);
    });
  });

  $("btnLokasiku").addEventListener("click", function () {
    if (!navigator.geolocation) {
      alert("Peramban tidak mendukung lokasi.");
      return;
    }
    navigator.geolocation.getCurrentPosition(
      function (p) {
        balik(p.coords.latitude, p.coords.longitude).then(function (nama) {
          setTitik("jemput", p.coords.latitude, p.coords.longitude, nama);
        });
      },
      function () {
        alert(
          "Lokasi tidak dapat diakses. Izinkan akses lokasi atau ketuk peta.",
        );
      },
      { timeout: 8000 },
    );
  });

  $("tawaran").addEventListener("input", perbaruiTombol);
  form.addEventListener("submit", function (e) {
    if (!(state.jemput && state.tujuan)) {
      e.preventDefault();
      alert(
        "Pilih lokasi jemput dan tujuan dari daftar saran atau dengan mengetuk peta.",
      );
    }
  });

  if (AK.cfg.prefillTujuan) {
    var t = AK.cfg.prefillTujuan;
    setTitik("tujuan", t.lat, t.lng, t.nama);
    state.aktif = "jemput";
  }
  perbaruiTombol();
})();
