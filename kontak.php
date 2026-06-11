<?php
$pageTitle = 'Kontak & Booking';
$page = 'contact';
$lapangan = $_GET['lapangan'] ?? 'Lapangan pilihan Anda';
include 'includes/header.php';
?>

<section class="section">
  <h2 class="section-title">Form Booking Lapangan</h2>
  <p class="section-subtitle">Isi data di bawah ini, lalu kirim ke admin untuk konfirmasi jadwal dan ketersediaan.</p>
  <div class="grid grid-3" style="align-items:start;">
    <article class="card">
      <div class="card-body">
        <h3>Informasi Pesanan</h3>
        <p><strong>Lapangan yang dipilih:</strong> <?= htmlspecialchars($lapangan) ?></p>
        <p><strong>Jam operasional:</strong> 06.00 - 00.00 WIB</p>
        <p><strong>Kontak admin:</strong> +62 861-6064-569</p>
      </div>
    </article>
    <article class="card">
      <div class="card-body">
        <h3>Hubungi via WhatsApp</h3>
        <p>Klik tombol di bawah untuk langsung mengirimkan detail pesanan ke admin kami.</p>
        <a class="btn btn-primary" href="https://wa.me/628616064569?text=Halo%20SportArena%2C%20saya%20ingin%20booking%20<?= urlencode($lapangan) ?>" style="margin-top:12px;">Pesan via WhatsApp</a>
      </div>
    </article>
    <article class="card">
      <div class="card-body">
        <h3>Data yang perlu disiapkan</h3>
        <p>1. Nama pemesan<br>2. Tanggal & jam sewa<br>3. Durasi bermain<br>4. Jenis olahraga</p>
      </div>
    </article>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
