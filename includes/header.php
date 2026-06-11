<?php
$pageTitle = $pageTitle ?? 'SportArena';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> - Sewa Lapangan</title>
  <style>
    :root { --green:#22c55e; --green2:#16a34a; --blue:#2563eb; --blue2:#1d4ed8; --dark:#111827; --muted:#4b5563; --soft:#f3f4f6; --card:#fff; }
    * { box-sizing:border-box; margin:0; padding:0; font-family:Segoe UI, Arial, sans-serif; }
    body { background:#f8fafc; color:#111827; line-height:1.6; }
    a { text-decoration:none; color:inherit; }
    .topbar { background:rgba(17,24,39,0.95); color:#fff; position:sticky; top:0; z-index:10; }
    .nav-wrap { max-width:1100px; margin:0 auto; padding:14px 20px; display:flex; justify-content:space-between; align-items:center; gap:12px; }
    .brand { font-size:1.2rem; font-weight:800; color:#fff; }
    .nav-links { display:flex; gap:10px; flex-wrap:wrap; }
    .nav-links a { padding:8px 12px; border-radius:999px; color:#e5e7eb; font-weight:600; }
    .nav-links a.active, .nav-links a:hover { background:#1f2937; color:#fff; }
    .hero { background:linear-gradient(rgba(15,23,42,0.7), rgba(15,23,42,0.75)), url('https://images.unsplash.com/photo-1544698310-74ea9d1c8258?q=80&w=1200&auto=format&fit=crop'); background-size:cover; background-position:center; padding:90px 20px; }
    .hero-inner { max-width:1100px; margin:0 auto; color:#fff; }
    .hero h1 { font-size:2.6rem; line-height:1.2; max-width:760px; }
    .hero p { margin-top:14px; color:#e5e7eb; max-width:700px; }
    .hero-actions { display:flex; gap:12px; flex-wrap:wrap; margin-top:24px; }
    .btn { display:inline-block; padding:12px 18px; border-radius:999px; font-weight:700; transition:0.2s; }
    .btn-primary { background:var(--green); color:#052e16; }
    .btn-primary:hover { background:var(--green2); }
    .btn-secondary { background:#fff; color:#111827; }
    .btn-secondary:hover { background:#e5e7eb; }
    .section { max-width:1100px; margin:0 auto; padding:60px 20px; }
    .section-title { text-align:center; font-size:2rem; margin-bottom:10px; color:var(--dark); }
    .section-subtitle { text-align:center; color:var(--muted); margin-bottom:28px; }
    .grid { display:grid; gap:24px; }
    .grid-3 { grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); }
    .card { background:var(--card); border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(15,23,42,0.08); border:1px solid #eef2f7; }
    .thumb { width:100%; height:180px; object-fit:cover; display:block; }
    .card-body { padding:18px; }
    .badge { display:inline-block; font-size:.78rem; color:#166534; background:#dcfce7; border-radius:999px; padding:4px 8px; margin-bottom:8px; font-weight:700; }
    .card h3 { font-size:1.15rem; margin-bottom:8px; }
    .card p { color:var(--muted); font-size:.95rem; }
    .price { color:var(--green2); font-weight:800; font-size:1.05rem; margin-top:10px; }
    .mini-grid { display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap; margin-top:12px; }
    .pill { display:inline-block; padding:8px 12px; border-radius:10px; background:#eff6ff; color:#1e3a8a; font-weight:700; font-size:.92rem; }
    .info-box { background:#eff6ff; border:1px solid #bfdbfe; border-radius:14px; padding:18px; color:#1e3a8a; }
    .testi-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:18px; }
    .quote { font-style:italic; color:var(--muted); margin-bottom:10px; }
    .author { font-weight:700; color:var(--dark); }
    .footer { background:#111827; color:#cbd5e1; padding:40px 20px 18px; }
    .footer-inner { max-width:1100px; margin:0 auto; display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:20px; }
    .footer h4 { color:#fff; margin-bottom:10px; font-size:1rem; }
    .footer a { color:#bfdbfe; display:block; margin-bottom:6px; }
    .copy { text-align:center; font-size:.9rem; color:#94a3b8; margin-top:18px; }
    @media (max-width: 700px) { .hero h1 { font-size:2rem; } .nav-links { justify-content:flex-end; } }
  </style>
</head>
<body>

<header class="topbar">
  <div class="nav-wrap">
    <a class="brand" href="index.php">SportArena</a>
    <nav class="nav-links">
      <a class="<?= $page == 'home' ? 'active' : '' ?>" href="index.php">Beranda</a>
      <a class="<?= $page == 'lapangan' ? 'active' : '' ?>" href="lapangan.php">Lapangan</a>
      <a class="<?= $page == 'about' ? 'active' : '' ?>" href="tentang.php">Tentang</a>
      <a class="<?= $page == 'contact' ? 'active' : '' ?>" href="kontak.php">Kontak</a>
    </nav>
  </div>
</header>
