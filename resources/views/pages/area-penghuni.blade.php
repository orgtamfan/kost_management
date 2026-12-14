<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Kosan Anwar – Area Penghuni</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">
@vite(['resources/css/pages/area-penghuni.css'])
</head>
<body>

<section id="login">
  <form class="lbox" id="lform">
    <div class="lbox-head">
      <span class="eyebrow">PORTAL PENGHUNI</span>
      <h1>Kosan Anwar</h1>
    </div>
    <p>Masuk untuk melihat tagihan bulanan, mengunggah bukti transfer, dan melaporkan keluhan kamar.</p>
    <label>Email<input type="email" id="em" autocomplete="username" placeholder="nama@email.com" required></label>
    <label>Kata sandi<input type="password" id="pw" autocomplete="current-password" placeholder="Masukkan kata sandi" required></label>
    <p class="err hidden" id="lerr"></p>
    <button class="btn" type="submit">Masuk ke Portal</button>
    <div class="lbox-foot">
      <span>Gunakan kredensial yang diberikan oleh pemilik kost.</span>
      <a href="{{ route('home') }}" class="back-link">← Kembali ke halaman depan</a>
    </div>
  </form>
</section>

<div id="app" class="hidden">
  <header class="top">
    <div class="in">
      <div>
        <div class="brand">Kosan Anwar</div>
        <div class="who" id="who"></div>
      </div>
      <div class="top-actions">
        <a href="{{ route('home') }}" class="top-link">Halaman Publik</a>
        <button id="out" type="button">Keluar</button>
      </div>
    </div>
  </header>

  <div class="app-shell">
    <nav aria-label="Menu penghuni">
      <div class="in" id="nav">
        <button data-v="home" aria-current="page">Beranda</button>
        <button data-v="bill">Tagihan</button>
        <button data-v="issue">Keluhan</button>
        <button data-v="profile">Profil</button>
      </div>
    </nav>

    <main id="view"></main>
  </div>
</div>

<dialog id="dPay" aria-labelledby="pT">
  <form id="fPay" class="stack">
    <h2 id="pT">Unggah bukti transfer</h2>
    <p class="sub" id="pS"></p>
    <div class="bank">Transfer ke <b>BCA 1234567890</b> a.n. Anwar (contoh). Setelah itu unggah foto bukti transfernya.</div>
    <div class="drop">
      <label>Foto bukti transfer (PNG atau JPG, maks. 2 MB)
        <input type="file" id="pF" accept="image/png,image/jpeg">
      </label>
      <img id="pI" alt="Pratinjau bukti transfer" class="hidden">
    </div>
    <p class="err hidden" id="pE"></p>
    <div class="row">
      <button type="button" class="btn alt" data-close>Batal</button>
      <button class="btn" id="pB" disabled>Kirim bukti</button>
    </div>
  </form>
</dialog>

<dialog id="dIss" aria-labelledby="iT">
  <form id="fIss" class="stack">
    <h2 id="iT">Laporkan kerusakan</h2>
    <label>Judul keluhan<input id="iJ" maxlength="60" placeholder="Contoh: Lampu kamar mandi mati" required></label>
    <label>Deskripsi<textarea id="iD" placeholder="Jelaskan apa yang rusak dan sejak kapan" required></textarea></label>
    <div class="drop">
      <label>Foto kerusakan (PNG atau JPG, maks. 2 MB, opsional)
        <input type="file" id="iF" accept="image/png,image/jpeg">
      </label>
      <img id="iI" alt="Pratinjau foto kerusakan" class="hidden">
    </div>
    <p class="err hidden" id="iE"></p>
    <div class="row">
      <button type="button" class="btn alt" data-close>Batal</button>
      <button class="btn">Kirim keluhan</button>
    </div>
  </form>
</dialog>

<dialog id="dKw" aria-labelledby="kT">
  <div class="stack">
    <h2 id="kT">Kuitansi digital</h2>
    <div class="kw" id="kBody"></div>
    <button class="btn" data-close>Tutup</button>
  </div>
</dialog>

<div id="toast" class="hidden" role="status" aria-live="polite"></div>

@vite(['resources/js/pages/area-penghuni.js'])
</body>
</html>
