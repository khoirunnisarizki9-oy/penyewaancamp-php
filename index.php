<?php
session_start();
$logged = isset($_SESSION['user']);
require 'helpers.php';
$items = get_items();
// For beranda, show first 6 popular items
$popular = array_slice($items, 0, 6);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>RentCamp - Beranda</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
  <div class="brand">
    <img src="logo.png" alt="RentCamp">
    <span class="title">RentCamp</span>
  </div>
  <div class="menu">
    <a href="index.php">Beranda</a>
    <a href="alat.php">Daftar Alat</a>
    <a href="<?php echo $logged ? 'sewa.php' : 'login.php'; ?>">Sewa</a>
    <a href="<?php echo $logged ? 'penyewa.php' : 'login.php'; ?>">Data Penyewa</a>
    <a href="tentang.php">Tentang</a>
    <?php if($logged): ?>
      <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user']['nama']); ?>)</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </div>
</nav>

<div class="container">
  <div class="card hero">
    <div class="left">
      <h1>Butuh perlengkapan camping? Sewa cepat di RentCamp</h1>
      <p>Kami menyediakan perlengkapan camping lengkap untuk petualanganmu. Login untuk mulai melakukan penyewaan.</p>
      <a href="<?php echo $logged ? 'sewa.php' : 'login.php'; ?>"><button class="btn">Sewa Sekarang</button></a>
    </div>
    <div style="width:250px">
      <img src="logo.png" style="width:100%;border-radius:6px">
    </div>
  </div>

  <h3>Peralatan Populer</h3>
  <div class="grid">
    <div class="card"><img class="thumb" src="uploads/1 set alat masak.jpg" alt="1 Set Alat Masak"><p class="item-title">1 Set Alat Masak</p></div>
    <div class="card"><img class="thumb" src="uploads/1 set paket 4 orang.jpg" alt="1 Set Paket 4 Orang"><p class="item-title">1 Set Paket 4 Orang</p></div>
    <div class="card"><img class="thumb" src="uploads/1 set paket 6 orang.jpg" alt="1 Set Paket 6 Orang"><p class="item-title">1 Set Paket 6 Orang</p></div>
    <div class="card"><img class="thumb" src="uploads/1set paket 2 orang.jpg" alt="1 Set Paket 2 Orang"><p class="item-title">1 Set Paket 2 Orang</p></div>
    <div class="card"><img class="thumb" src="uploads/carrier 45.webp" alt="Carrier 45"><p class="item-title">Carrier 45</p></div>
    <div class="card"><img class="thumb" src="uploads/carrier 60.webp" alt="Carrier 60"><p class="item-title">Carrier 60</p></div>
    <div class="card"><img class="thumb" src="uploads/kompor portable + gas camping.jpg" alt="Kompor Portable Gas Camping"><p class="item-title">Kompor Portable Gas Camping</p></div>
    <div class="card"><img class="thumb" src="uploads/kompor portable.jpg" alt="Kompor Portable"><p class="item-title">Kompor Portable</p></div>
    <div class="card"><img class="thumb" src="uploads/kursi lipat.jpg" alt="Kursi Lipat"><p class="item-title">Kursi Lipat</p></div>
    <div class="card"><img class="thumb" src="uploads/lampu kepala camping.jpg" alt="Lampu Kepala Camping"><p class="item-title">Lampu Kepala Camping</p></div>
    <div class="card"><img class="thumb" src="uploads/lampu tenda.jpg" alt="Lampu Tenda"><p class="item-title">Lampu Tenda</p></div>
    <div class="card"><img class="thumb" src="uploads/matras.jpg" alt="Matras"><p class="item-title">Matras</p></div>
    <div class="card"><img class="thumb" src="uploads/meja lipat.jpg" alt="Meja Lipat"><p class="item-title">Meja Lipat</p></div>
    <div class="card"><img class="thumb" src="uploads/paket alat masak.jpg" alt="Paket Alat Masak"><p class="item-title">Paket Alat Masak</p></div>
    <div class="card"><img class="thumb" src="uploads/paket meja 1 kursi 2.jpg" alt="Paket Meja 1 Kursi 2"><p class="item-title">Paket Meja 1 Kursi 2</p></div>
    <div class="card"><img class="thumb" src="uploads/paket meja 1 kursi 4.jpeg" alt="Paket Meja 1 Kursi 4"><p class="item-title">Paket Meja 1 Kursi 4</p></div>
    <div class="card"><img class="thumb" src="uploads/paket meja 1 kursi 6.jpg" alt="Paket Meja 1 Kursi 6"><p class="item-title">Paket Meja 1 Kursi 6</p></div>
    <div class="card"><img class="thumb" src="uploads/sepatu pria.jpg" alt="Sepatu Pria"><p class="item-title">Sepatu Pria</p></div>
    <div class="card"><img class="thumb" src="uploads/sepatu wanita.jpg" alt="Sepatu Wanita"><p class="item-title">Sepatu Wanita</p></div>
    <div class="card"><img class="thumb" src="uploads/sliping bag.jpg" alt="Sliping Bag"><p class="item-title">Sliping Bag</p></div>
    <div class="card"><img class="thumb" src="uploads/tas camping u35.jpg" alt="Tas Camping U35"><p class="item-title">Tas Camping U35</p></div>
    <div class="card"><img class="thumb" src="uploads/tenda 4 orang.webp" alt="Tenda 4 Orang"><p class="item-title">Tenda 4 Orang</p></div>
    <div class="card"><img class="thumb" src="uploads/tenda 6 orang.jpg" alt="Tenda 6 Orang"><p class="item-title">Tenda 6 Orang</p></div>
    <div class="card"><img class="thumb" src="uploads/tenda 2 orang.jpg" alt="Tenda 2 Orang"><p class="item-title">Tenda 2 Orang</p></div>
    <div class="card"><img class="thumb" src="uploads/tongkat camping.jpg" alt="Tongkat Camping"><p class="item-title">Tongkat Camping</p></div>
  </div><!-- end grid -->

  <!-- Kontak Kami di bawah daftar alat -->
  <section class="contact-section">
    <h3>Kontak Kami</h3>
    <p><strong>RentCamp - Sewa Alat Camping</strong></p>
    <p class="small">Jl. Raya Petualangan No. 88, Kadipiro, Surakarta, Jawa Tengah 57136</p>
    <p class="small">Phone: 0882-0082-36358 (Admin 1: Abri) | 0882-0059-07958 (Admin 2: Sasa)</p>
    <p class="small">Email: info@rentcamp.id</p>
    <p class="small">Website: <a href="https://rentcamp.id" target="_blank">https://rentcamp.id</a></p>
    <p class="muted">© 2025 RentCamp. All Rights Reserved.<br>Designed by RentCamp Team</p>
  </section>
</div><!-- end container -->

<footer class="footer">
  <div class="inner">
    <div>© 2025 RentCamp</div>
    <div>Instagram • WhatsApp • TikTok</div>
  </div>
</footer>
</body>
</html>
