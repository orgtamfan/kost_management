<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Kosan Anwar – Kamar kosong di Kedaton, Bandar Lampung</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css">
<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js" defer></script>
@vite(['resources/css/pages/calon-penghuni.css'])
</head>
<body>

<header class="top">
  <div class="wrap nav-inner">
    <div class="nav-left">
      <a href="{{ route('home') }}" class="brand">Kosan Anwar</a>
      <nav class="nav-links" aria-label="Navigasi utama">
        <a href="#ringkasan">Tentang Kost</a>
        <a href="#kamar">Kamar</a>
        <a href="#fasilitas">Fasilitas</a>
        <a href="#lokasi">Lokasi</a>
      </nav>
    </div>
    <div class="nav-actions">
      <a class="btn secondary" id="waTop" href="#" target="_blank" rel="noopener">Daftar / Ajukan Sewa</a>
      <a class="btn primary" href="{{ route('login') }}">Masuk</a>
    </div>
  </div>
</header>

<main>
  <!-- Hero Galeri Foto Asimetris (Bento Grid 5 Foto, Zero-Radius) -->
  <section class="gallery-section">
    <div class="wrap">
      <div class="bento-grid" aria-label="Galeri foto Kosan Anwar">
        <div class="bento-item bento-main">
          <svg viewBox="0 0 600 420" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="600" height="420" fill="#12400a"/>
            <rect x="0" y="330" width="600" height="90" fill="#0d2e07"/>
            <rect x="64" y="96" width="472" height="248" fill="#1b481d" stroke="#74c365" stroke-width="1.5"/>
            <path d="M48 104 L300 42 L552 104 Z" fill="#224d2a"/>
            <rect x="96" y="136" width="90" height="72" fill="#eaf6e7"/>
            <rect x="206" y="136" width="90" height="72" fill="#eaf6e7"/>
            <rect x="316" y="136" width="90" height="72" fill="#74c365" opacity="0.85"/>
            <rect x="426" y="136" width="76" height="72" fill="#eaf6e7"/>
            <rect x="96" y="236" width="90" height="72" fill="#74c365" opacity="0.55"/>
            <rect x="206" y="236" width="90" height="72" fill="#eaf6e7"/>
            <rect x="336" y="230" width="70" height="114" fill="#000000"/>
            <circle cx="394" cy="288" r="3.5" fill="#74c365"/>
          </svg>
          <div class="bento-scrim">
            <span class="eyebrow">PROYEK HUNIAN · KEDATON</span>
            <p class="bento-title">Fasad Kosan Anwar — 8 Unit Eksklusif</p>
          </div>
          <a href="#kamar" class="btn-radial" aria-label="Lihat daftar kamar">→</a>
        </div>

        <div class="bento-item">
          <svg viewBox="0 0 320 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="320" height="200" fill="#f7f7f7"/>
            <rect y="146" width="320" height="54" fill="#e6e6e6"/>
            <rect x="36" y="30" width="84" height="62" fill="#eaf6e7" stroke="#12400a" stroke-width="2"/>
            <rect x="142" y="92" width="144" height="56" fill="#224d2a"/>
            <rect x="150" y="78" width="44" height="18" fill="#ffffff"/>
            <rect x="202" y="78" width="44" height="18" fill="#ffffff"/>
            <rect x="202" y="28" width="68" height="22" fill="#74c365"/>
          </svg>
          <div class="bento-scrim compact">
            <span class="eyebrow">INTERIOR</span>
            <p class="bento-label">Kamar Tidur Ber-AC</p>
          </div>
        </div>

        <div class="bento-item">
          <svg viewBox="0 0 320 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="320" height="200" fill="#fafafa"/>
            <rect y="146" width="320" height="54" fill="#d0d0d0"/>
            <rect x="44" y="38" width="68" height="94" fill="#ffffff" stroke="#12400a" stroke-width="2"/>
            <circle cx="78" cy="68" r="14" fill="#74c365" opacity="0.4"/>
            <rect x="154" y="96" width="96" height="50" fill="#ffffff" stroke="#12400a" stroke-width="2"/>
            <path d="M235 42 v24 M222 66 h26" stroke="#224d2a" stroke-width="3"/>
          </svg>
          <div class="bento-scrim compact">
            <span class="eyebrow">SANITASI</span>
            <p class="bento-label">Kamar Mandi Dalam</p>
          </div>
        </div>

        <div class="bento-item">
          <svg viewBox="0 0 320 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="320" height="200" fill="#12400a"/>
            <rect x="28" y="38" width="264" height="124" fill="#1b481d" stroke="#74c365" stroke-width="1.5"/>
            <rect x="52" y="72" width="94" height="64" fill="#224d2a" opacity="0.5"/>
            <rect x="174" y="72" width="94" height="64" fill="#74c365" opacity="0.25"/>
            <circle cx="99" cy="104" r="14" fill="#224d2a"/>
            <circle cx="221" cy="104" r="14" fill="#74c365"/>
          </svg>
          <div class="bento-scrim compact">
            <span class="eyebrow">FASILITAS</span>
            <p class="bento-label">Area Parkir Luas</p>
          </div>
        </div>

        <div class="bento-item">
          <svg viewBox="0 0 320 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="320" height="200" fill="#f7f7f7"/>
            <rect y="138" width="320" height="62" fill="#e6e6e6"/>
            <rect x="44" y="74" width="232" height="64" fill="#ffffff" stroke="#12400a" stroke-width="2"/>
            <rect x="68" y="34" width="60" height="30" fill="#74c365"/>
            <rect x="148" y="34" width="104" height="30" fill="#224d2a"/>
          </svg>
          <div class="bento-scrim compact">
            <span class="eyebrow">AREA BERSAMA</span>
            <p class="bento-label">Dapur &amp; Ruang Santai</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Header Info Kost & Status -->
  <section class="property-header">
    <div class="wrap prop-header-inner">
      <div class="prop-title-group">
        <span class="eyebrow text-primary">BANDAR LAMPUNG · KEDATON</span>
        <h1>Kosan Anwar</h1>
        <p class="prop-subtitle">Kosan nyaman &amp; strategis di Kedaton, Bandar Lampung · Jl. Sultan Haji Gg. Perintis IV No. 30</p>
      </div>
      <div class="prop-status-card">
        <div class="status-block">
          <span class="eyebrow">STATUS UNIT</span>
          <div class="status-line">
            <span class="status-pill">Tersedia</span>
            <span id="countTxt" class="status-count"></span>
          </div>
        </div>
        <div class="status-divider" aria-hidden="true"></div>
        <div class="price-summary">
          <span class="eyebrow">MULAI DARI</span>
          <strong class="price-value">Rp650.000 <small>/ bulan</small></strong>
        </div>
      </div>
    </div>
  </section>

  <!-- Navigasi Tab Horizontal -->
  <div class="prop-tabs-wrap">
    <div class="wrap">
      <nav class="prop-tabs" aria-label="Bagian halaman kosan">
        <a href="#ringkasan" class="prop-tab is-active" data-section-tab="ringkasan">Ringkasan</a>
        <a href="#kamar" class="prop-tab" data-section-tab="kamar">Daftar Kamar</a>
        <a href="#fasilitas" class="prop-tab" data-section-tab="fasilitas">Fasilitas</a>
        <a href="#peraturan" class="prop-tab" data-section-tab="peraturan">Peraturan Kost</a>
      </nav>
    </div>
  </div>

  <!-- Konten Ringkasan (2 Kolom) -->
  <section class="overview-section" id="ringkasan">
    <div class="wrap overview-grid">
      <div class="overview-left">
        <span class="eyebrow">RINGKASAN PROPERTI</span>
        <h2>Standar hunian tenang dan terkelola</h2>
        <p class="overview-desc">
          Kosan Anwar menawarkan lingkungan hunian yang tenang, bersih, dan aman di kawasan Kedaton, Bandar Lampung.
          Dekat dengan kampus, pusat perbelanjaan, kuliner, serta akses transportasi utama—ideal untuk mahasiswa maupun karyawan.
        </p>

        <div class="amenities-2col">
          <div class="amenity-item">
            <span class="amenity-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>
            </span>
            <div>
              <strong>WiFi Cepat</strong>
              <span>Koneksi stabil 24 jam</span>
            </div>
          </div>

          <div class="amenity-item">
            <span class="amenity-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter"><path d="M12 2v20M17 5l-5 5-5-5M17 19l-5-5-5 5M2 12h20M5 7l5 5-5 5M19 7l-5 5 5 5"/></svg>
            </span>
            <div>
              <strong>Pilihan Kamar AC</strong>
              <span>Sejuk &amp; sirkulasi baik</span>
            </div>
          </div>

          <div class="amenity-item">
            <span class="amenity-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter"><path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.683 3 4 3.683 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/><line x1="10" y1="5" x2="8" y2="7"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
            </span>
            <div>
              <strong>Kamar Mandi Dalam</strong>
              <span>Bersih &amp; air lancar</span>
            </div>
          </div>

          <div class="amenity-item">
            <span class="amenity-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter"><rect x="3" y="3" width="18" height="18"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>
            </span>
            <div>
              <strong>Parkir Motor / Mobil</strong>
              <span>Area parkir aman &amp; tertata</span>
            </div>
          </div>

          <div class="amenity-item">
            <span class="amenity-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </span>
            <div>
              <strong>Akses 24 Jam</strong>
              <span>Kunci gerbang untuk penghuni</span>
            </div>
          </div>

          <div class="amenity-item">
            <span class="amenity-icon" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" stroke-linejoin="miter"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
            </span>
            <div>
              <strong>Dapur Bersama</strong>
              <span>Kompor &amp; area cuci piring</span>
            </div>
          </div>
        </div>
      </div>

      <aside class="overview-right">
        <div class="booking-card">
          <div class="booking-card-head">
            <span class="eyebrow text-primary">BOOKING LANGSUNG</span>
            <h3>Siap Survei atau Pesan Kamar?</h3>
            <p>Cek status 8 unit kamar secara real-time di bawah ini atau hubungi pemilik untuk jadwal survei lokasi.</p>
          </div>
          <ul class="booking-highlights">
            <li>Tanpa biaya perantara</li>
            <li>Pembayaran bulanan transparan</li>
            <li>Sudah termasuk air &amp; WiFi</li>
          </ul>
          <div class="booking-actions">
            <a href="#kamar" class="btn primary full-w">Pilih Kamar Tersedia</a>
            <a href="#lokasi" class="btn tertiary full-w">Lihat Lokasi &amp; Peta</a>
          </div>
        </div>
      </aside>
    </div>
  </section>

  <!-- Section Daftar Kamar & Papan Status -->
  <section class="list" id="kamar">
    <div class="wrap">
      <div class="status-board-card">
        <div class="board-head">
          <div>
            <span class="eyebrow">KETERSEDIAAN REAL-TIME</span>
            <h2>Status <span id="totalRooms">8</span> Kamar Hari Ini</h2>
            <p class="board-sub">Klik nomor kamar untuk melihat detail lengkap dan pratinjau ruangan.</p>
          </div>
          <div class="board-legend">
            <span class="legend-item"><i class="dot-available"></i> Kosong</span>
            <span class="legend-item"><i class="dot-occupied"></i> Terisi</span>
          </div>
        </div>
        <div class="board" id="board"></div>
      </div>

      <div class="bar">
        <div>
          <span class="eyebrow">KATALOG UNIT</span>
          <h2>Daftar kamar</h2>
        </div>
        <div class="chips" id="chips" role="group" aria-label="Filter kamar">
          <button class="chip" data-f="kosong" aria-pressed="true">Kosong saja</button>
          <button class="chip" data-f="semua" aria-pressed="false">Semua kamar</button>
          <button class="chip" data-f="ac" aria-pressed="false">Ber-AC</button>
          <button class="chip" data-f="murah" aria-pressed="false">Termurah dulu</button>
        </div>
      </div>

      <div class="grid" id="grid"></div>
    </div>
  </section>

  <!-- Section Fasilitas & Peraturan Kost -->
  <section class="info-panels" id="fasilitas">
    <div class="wrap info-panels-grid">
      <div class="info-card">
        <span class="eyebrow">STANDAR UNIT</span>
        <h3>Fasilitas Lengkap Kosan</h3>
        <ul class="check-list">
          <li>Kasur busa/springbed, bantal, dan lemari pakaian</li>
          <li>Meja belajar &amp; kursi di setiap unit kamar</li>
          <li>WiFi berkecepatan tinggi di seluruh area lantai 1 &amp; 2</li>
          <li>Area jemuran pakaian beratap &amp; dapur bersama</li>
          <li>Sistem keamanan gerbang &amp; pencahayaan malam</li>
        </ul>
      </div>

      <div class="info-card" id="peraturan">
        <span class="eyebrow">TATA TERTIB</span>
        <h3>Peraturan Kost</h3>
        <ul class="rule-list">
          <li>Wajib menjaga kebersihan kamar dan area bersama</li>
          <li>Tamu menginap wajib melapor terlebih dahulu kepada pemilik</li>
          <li>Menjaga ketenangan lingkungan setelah pukul 22.00 WIB</li>
          <li>Dilarang membawa barang terlarang atau hewan peliharaan besar</li>
          <li>Pembayaran sewa dilakukan setiap awal bulan melalui portal penghuni</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Section Lokasi -->
  <section class="loc" id="lokasi">
    <div class="wrap">
      <div class="box">
        <div>
          <span class="eyebrow text-primary">LOKASI STRATEGIS</span>
          <h2>Lokasi kosan</h2>
          <address>Jl. Sultan Haji Gg. Perintis IV No. 30,<br>Kedaton, Kec. Kedaton,<br>Kota Bandar Lampung, Lampung 35132</address>
        </div>
        <div class="acts">
          <a class="btn primary" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Jl.+Sultan+Haji+Gg.+Perintis+IV+No.+30+Kedaton+Bandar+Lampung">Buka di Google Maps</a>
          <a class="btn secondary" id="waLoc" target="_blank" rel="noopener" href="#">Tanya lewat WhatsApp</a>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="wrap footer-inner">
    <div>
      <strong>Kosan Anwar</strong> · 8 unit kamar · Kedaton, Bandar Lampung
    </div>
    <div class="footer-links">
      <a href="{{ route('login') }}">Portal Penghuni</a>
      <a href="{{ route('owner') }}">Panel Owner</a>
    </div>
  </div>
</footer>

<dialog id="dlg" aria-labelledby="dTitle">
  <div class="dhead">
    <h2 id="dTitle"></h2>
    <button class="x" id="dClose" aria-label="Tutup">✕</button>
  </div>
  <div class="tabs">
    <button class="chip" data-t="foto" aria-pressed="true">Foto</button>
    <button class="chip" data-t="360" aria-pressed="false">Video 360°</button>
  </div>
  <div class="media" id="media"></div>
  <p class="hint" id="hint"></p>
  <div class="dbody">
    <dl class="dl" id="dl"></dl>
    <ul class="fac" id="dFac"></ul>
    <a class="btn primary" id="dWa" target="_blank" rel="noopener" href="#">Tanya kamar ini</a>
  </div>
</dialog>

@vite(['resources/js/pages/calon-penghuni.js'])
<script>
  document.querySelectorAll('[data-section-tab]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('[data-section-tab]').forEach(function (t) {
        t.classList.remove('is-active');
      });
      tab.classList.add('is-active');
    });
  });
</script>
</body>
</html>
