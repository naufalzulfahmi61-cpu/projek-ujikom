<?php
$pageTitle = 'Daftar Lapangan';
$page = 'lapangan';
$lapangan = [
  ['nama'=>'Lapangan Futsal Vinyl','harga'=>150000,'foto'=>'https://cdn-dam.kompas.id/images/2026/02/05/cc6e567555006d46d6a54f315b5ac285-FAK_8833.jpg','detail'=>'Standar turnamen, lantai tidak licin, pencahayaan bagus untuk malam hari.'],
  ['nama'=>'Lapangan Badminton Karpet','harga'=>60000,'foto'=>'https://tshirtbar.id/wp-content/uploads/2020/09/Sukamuljo_and_Gideon_at_the_2018_Asian_Games_mens_team_semi-final-700x434.jpg','detail'=>'Karpet Yonex, 4 lapangan, dan suasana nyaman untuk latihan atau pertandingan.'],
  ['nama'=>'Lapangan Basket Indoor','harga'=>200000,'foto'=>'https://img.antarafoto.com/cache/1200x800/2023/08/04/timnas-basket-indonesia-menang-atas-timnas-uae-17kg0-dom.jpg','detail'=>'Wooden floor, ring profesional, cocok untuk latihan tim dan komunitas.'],
];
include 'includes/header.php';
?>

<section class="section">
  <h2 class="section-title">Pilihan Lapangan Kami</h2>
  <p class="section-subtitle">Pilih jenis lapangan, masukkan durasi, lalu klik tombol sewa untuk langsung ke WhatsApp.</p>
  <div class="grid grid-3">
    <?php foreach ($lapangan as $item): ?>
      <article class="card">
        <img class="thumb" src="<?= $item['foto'] ?>" alt="<?= $item['nama'] ?>">
        <div class="card-body">
          <span class="badge">Ready Booking</span>
          <h3><?= $item['nama'] ?></h3>
          <p><?= $item['detail'] ?></p>
          <div class="mini-grid">
            <span class="price">Rp <?= number_format($item['harga'], 0, ',', '.') ?>/jam</span>
            <a class="btn btn-primary" href="kontak.php?lapangan=<?= urlencode($item['nama']) ?>">Sewa Sekarang</a>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="info-box">
    <strong>Tips booking:</strong> pilih durasi yang diinginkan, lalu isi form di halaman kontak agar kami bisa membantu konfirmasi jadwal dengan cepat.
  </div>
</section>

<?php include 'includes/footer.php'; ?>
