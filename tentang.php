<?php
session_start();
require 'helpers.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tentang - RentCamp</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav_simple.php'; ?>

<div class="container">
  <div class="card">
    <h2>Tentang RentCamp</h2>
    <p class="small">
      <span class="title">RentCamp</span> adalah layanan penyewaan perlengkapan camping terpercaya yang menyediakan
      berbagai alat dan perlengkapan outdoor untuk kegiatan alam terbuka Anda. Kami hadir untuk mendukung
      para pecinta alam agar bisa menikmati petualangan tanpa perlu repot membawa peralatan sendiri.
    </p>
    <p class="small">
      Dengan sistem sewa yang mudah, harga terjangkau, serta kondisi alat yang selalu bersih dan terawat,
      RentCamp menjadi solusi tepat bagi pendaki, keluarga, maupun komunitas yang ingin menikmati aktivitas camping dengan nyaman.
    </p>
  </div>

  <div class="card">
    <h3>Visi Kami</h3>
    <p class="small">
      Menjadi penyedia layanan penyewaan perlengkapan camping terbaik di Indonesia yang mendukung gaya hidup sehat,
      mencintai alam, dan ramah lingkungan.
    </p>
  </div>

  <div class="card">
    <h3>Misi Kami</h3>
    <ul class="small">
      <li>Menyediakan perlengkapan camping yang berkualitas, bersih, dan aman digunakan.</li>
      <li>Memberikan pelayanan cepat, ramah, dan profesional kepada setiap pelanggan.</li>
      <li>Mendukung kegiatan outdoor dan wisata alam secara berkelanjutan.</li>
      <li>Membangun komunitas pecinta alam melalui kegiatan dan edukasi positif tentang alam bebas.</li>
    </ul>
  </div>

  <div class="card">
    <h3>Tentang Sewa Alat Camping</h3>
    <p class="small">
      Di RentCamp, Anda dapat menyewa berbagai macam perlengkapan seperti tenda, sleeping bag, matras,
      kompor portable, alat masak, carrier, dan perlengkapan camping lainnya.
      Semua alat kami tersedia dalam berbagai ukuran dan kapasitas, mulai dari paket untuk 2 orang hingga 6 orang.
    </p>
    <p class="small">
      Proses penyewaan dapat dilakukan dengan mudah melalui website kami, cukup login dan pilih alat yang diinginkan.
      Kami juga menyediakan layanan konsultasi untuk membantu memilih perlengkapan yang sesuai dengan kebutuhan perjalanan Anda.
    </p>
    <p class="small">
      Dengan RentCamp, berkemah jadi lebih praktis dan menyenangkan tanpa perlu khawatir perlengkapan!
    </p>
  </div>

  <div class="card contact">
    <h3>Kontak Kami</h3>
    <p><strong>RentCamp - Sewa Alat Camping</strong></p>
    <p class="small">Jl. Raya Petualangan No. 88, Kadipiro, Surakarta, Jawa Tengah 57136</p>
    <p class="small">Phone: 0882-0082-36358 (Admin 1: Abri) | 0882-0059-07958 (Admin 2: Sasa)</p>
    <p class="small">Email: info@rentcamp.id</p>
    <p class="small">Website: <a href="https://rentcamp.id" target="_blank">https://rentcamp.id</a></p>
    <p class="muted">© 2025 RentCamp. All Rights Reserved.<br>Designed by RentCamp Team</p>
  </div>

  <!-- Tombol Kembali ke Beranda -->
  <div class="card" style="text-align:center; margin-top:20px;">
    <a href="index.php" class="btn">⬅️ Kembali ke Beranda</a>
  </div>
</div>

</body>
</html>

<footer><div style="text-align:center;padding:8px 0;font-size:14px;">© 2025 RentCamp. by RentCamp Team</div></footer>
