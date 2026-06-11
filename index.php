<?php
$pageTitle = 'Beranda';
$page = 'home';
$lapangan = [
  ['nama'=>'Lapangan Futsal Vinyl','harga'=>150000,'foto'=>'https://cdn-dam.kompas.id/images/2026/02/05/cc6e567555006d46d6a54f315b5ac285-FAK_8833.jpg','detail'=>'Standar turnamen, lantai tidak licin, pencahayaan bagus untuk malam hari.'],
  ['nama'=>'Lapangan Badminton Karpet','harga'=>60000,'foto'=>'https://tshirtbar.id/wp-content/uploads/2020/09/Sukamuljo_and_Gideon_at_the_2018_Asian_Games_mens_team_semi-final-700x434.jpg','detail'=>'Karpet Yonex, 4 lapangan, dan suasana nyaman untuk latihan atau pertandingan.'],
  ['nama'=>'Lapangan Basket Indoor','harga'=>200000,'foto'=>'https://img.antarafoto.com/cache/1200x800/2023/08/04/timnas-basket-indonesia-menang-atas-timnas-uae-17kg0-dom.jpg','detail'=>'Wooden floor, ring profesional, cocok untuk latihan tim dan komunitas.'],
];
include 'includes/header.php';
?>

<section class="hero">
  <div class="hero-inner">
    <h1>Booking lapangan olahraga pilihan Anda dengan cepat dan mudah.</h1>
    <p>SportArena membantu Anda menyewa lapangan futsal, badminton, dan basket secara praktis melalui halaman PHP multipage yang terstruktur.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="lapangan.php">Lihat Daftar Lapangan</a>
      <a class="btn btn-secondary" href="kontak.php">Hubungi Admin</a>
    </div>
  </div>
</section>

<section class="section">
  <h2 class="section-title">Pilihan Lapangan Terpopuler</h2>
  <p class="section-subtitle">Tersedia berbagai jenis lapangan dengan harga per jam yang jelas.</p>
  <div class="grid grid-3">
    <?php foreach ($lapangan as $item): ?>
      <article class="card">
        <img class="thumb" src="<?= $item['foto'] ?>" alt="<?= $item['nama'] ?>">
        <div class="card-body">
          <h3><?= $item['nama'] ?></h3>
          <p><?= $item['detail'] ?></p>
          <p class="price">Rp <?= number_format($item['harga'], 0, ',', '.') ?>/jam</p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <h2 class="section-title">Apa kata pelanggan?</h2>
  <div class="testi-grid">
    <article class="card"><div class="card-body"><p class="quote">“Booking sangat mudah dan lapangannya bersih. Saya suka karena prosesnya cepat dan informatif.”</p><p class="author">- Budi, komunitas badminton</p></div></article>
    <article class="card"><div class="card-body"><p class="quote">“Website-nya rapi dan saya bisa langsung memilih jenis lapangan yang saya butuhkan.”</p><p class="author">- Andi, pemain futsal</p></div></article>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
