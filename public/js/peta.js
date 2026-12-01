/**
 * Peta sebaran POI — OpenStreetMap asli, disamakan dengan peta di aplikasi ARAHIN:
 * ubin raster OSM, latar #E9EDE6, titik berwarna (hijau/amber/terracotta) dengan cincin krem,
 * label nama bergaya krem, dan kotak BBOX offline bergaris putus-putus.
 */
(function () {
    'use strict';

    var el = document.getElementById('peta-arahim');
    var dataEl = document.getElementById('peta-titik');
    if (!el || !dataEl) return;

    if (typeof L === 'undefined') {
        el.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;'
            + 'font-size:13px;color:#737A73;text-align:center;padding:24px;">'
            + 'Pustaka peta gagal dimuat. Periksa koneksi lalu muat ulang halaman.</div>';
        return;
    }

    var titik = JSON.parse(dataEl.textContent || '[]');

    // Palet Daylight Frosted Glass — sama dengan Tokens.kt di aplikasi.
    var WARNA = {
        krem: '#FAFAF7',
        kremLembut: '#F5F4EE',
        garis: '#D8CBB5',
        hutan: '#3F6B4F',
        tinta: '#202420',
        redup: '#737A73',
        latar: '#E9EDE6'
    };

    // Batas offline yang dipakai aplikasi (108.90–109.75 E, -7.75–-7.15 S).
    var BBOX = { south: -7.75, west: 108.90, north: -7.15, east: 109.75 };
    var PURWOKERTO = [-7.4249, 109.2397];

    var peta = L.map(el, {
        center: PURWOKERTO,
        zoom: 13,
        zoomControl: false,
        attributionControl: true,
        preferCanvas: true
    });

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
    }).addTo(peta);

    L.control.zoom({ position: 'bottomright' }).addTo(peta);
    L.control.scale({ position: 'bottomleft', imperial: false }).addTo(peta);

    // Kotak batas offline, gaya sama dengan garis putus-putus di aplikasi.
    var kotakBbox = L.rectangle(
        [[BBOX.south, BBOX.west], [BBOX.north, BBOX.east]],
        {
            color: WARNA.hutan,
            weight: 1.8,
            dashArray: '6 5',
            fillColor: WARNA.hutan,
            fillOpacity: 0.04,
            interactive: false
        }
    ).addTo(peta);

    kotakBbox.bindTooltip('BBOX offline: Banyumas + Purwokerto (z0–15)', {
        permanent: true,
        direction: 'center',
        className: 'bbox-label'
    });

    var penanda = [];
    var tampilLabel = true;

    titik.forEach(function (t) {
        var ikon = L.divIcon({
            className: 'titik-poi',
            html: '<span class="titik-poi__dot" style="background:' + t.warna + '"></span>',
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        });

        var m = L.marker([t.lat, t.lon], { icon: ikon, riseOnHover: true }).addTo(peta);

        var isi = '<strong style="font-size:12px; color:' + WARNA.tinta + '">' + t.nama + '</strong>'
            + '<div style="font-size:11px; color:' + WARNA.redup + '; margin-top:2px;">' + t.kategori
            + ' · ' + t.status + '</div>'
            + '<div style="font-size:11px; color:' + (t.dalam ? WARNA.hutan : '#B86F52') + '; margin-top:2px;">'
            + (t.dalam ? 'Di dalam BBox' : 'Di luar BBox') + '</div>'
            + (t.dup ? '<div style="font-size:11px; color:#8C682B; margin-top:2px;">⚠ '
                + t.dup.meters + ' m dari ' + t.dup.nama + '</div>' : '');

        m.bindTooltip(isi, {
            direction: 'top',
            offset: [0, -10],
            opacity: 1,
            className: 'kartu-poi'
        });

        if (tampilLabel) {
            m.bindTooltip(t.nama, {
                permanent: true,
                direction: 'right',
                offset: [10, 0],
                className: 'label-poi'
            });
            m.openTooltip();
        }

        m.on('click', function () {
            if (t.url) window.location.href = t.url;
        });

        penanda.push({ marker: m, data: t });
    });

    function semuaTitik() {
        if (!penanda.length) {
            peta.setView(PURWOKERTO, 12);
            return;
        }
        var batas = L.latLngBounds(penanda.map(function (p) {
            return [p.data.lat, p.data.lon];
        }));
        peta.fitBounds(batas.pad(0.25), { maxZoom: 15 });
    }

    document.getElementById('peta-fit').addEventListener('click', semuaTitik);

    var tombolBbox = document.getElementById('peta-bbox');
    tombolBbox.addEventListener('click', function () {
        var tampil = peta.hasLayer(kotakBbox);
        if (tampil) {
            peta.removeLayer(kotakBbox);
        } else {
            kotakBbox.addTo(peta);
        }
        tombolBbox.textContent = 'Batas BBOX: ' + (tampil ? 'sembunyi' : 'tampil');
        tombolBbox.setAttribute('aria-pressed', tampil ? 'false' : 'true');
    });

    var tombolLabel = document.getElementById('peta-label');
    tombolLabel.addEventListener('click', function () {
        tampilLabel = !tampilLabel;
        penanda.forEach(function (p) {
            var m = p.marker;
            m.unbindTooltip();
            m.bindTooltip(p.data.nama, tampilLabel
                ? { permanent: true, direction: 'right', offset: [10, 0], className: 'label-poi' }
                : { direction: 'top', offset: [0, -10], className: 'label-poi' });
            if (tampilLabel) m.openTooltip();
        });
        tombolLabel.textContent = 'Label nama: ' + (tampilLabel ? 'tampil' : 'sembunyi');
        tombolLabel.setAttribute('aria-pressed', tampilLabel ? 'true' : 'false');
    });

    semuaTitik();

    // Ukuran kontainer bisa berubah saat sidebar diciutkan.
    window.addEventListener('resize', function () { peta.invalidateSize(); });
    setTimeout(function () { peta.invalidateSize(); }, 250);
})();