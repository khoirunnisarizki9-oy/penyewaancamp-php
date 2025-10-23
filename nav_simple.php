<?php
// nav_simple.php - RentCamp navbar (shared)
if(session_status() === PHP_SESSION_NONE) session_start();
?>
<style>
/* Navbar styles - RentCamp */
.rentcamp-navbar{
  background-color: rgba(46, 204, 113, 0.95); /* #2ecc71 95% */
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 18px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  backdrop-filter: blur(4px);
  font-family: 'Poppins', sans-serif;
}
.rentcamp-navbar .left,
.rentcamp-navbar .right{ display:flex; align-items:center; gap:12px; }
.rentcamp-logo{ display:flex; align-items:center; gap:10px; text-decoration:none; color:white; }
.rentcamp-logo img{ height:38px; width:auto; border-radius:6px; display:block; }
.rentcamp-logo .brand{ font-weight:700; font-size:18px; }
.rentcamp-navbar a.menu-link{ color:white; text-decoration:none; padding:6px 10px; border-radius:6px; font-weight:600; }
.rentcamp-navbar a.menu-link:hover{ background: rgba(255,255,255,0.08); }
.rentcamp-navbar .right{ gap:8px; }
.rentcamp-navbar .btn-ghost{ background:transparent; border:1px solid rgba(255,255,255,0.12); padding:6px 10px; border-radius:6px; color:white; font-weight:600; text-decoration:none; }
@media (max-width:780px){
  .rentcamp-navbar{ flex-direction:column; align-items:flex-start; padding:10px; gap:8px; }
  .rentcamp-navbar .right{ flex-wrap:wrap; }
  .rentcamp-logo .brand{ font-size:16px; }
}
/* ensure body content not hidden under navbar */
.rentcamp-navbar-placeholder{ height:62px; }
</style>

<nav class="rentcamp-navbar" role="navigation" aria-label="Main navigation">
  <div class="left">
    <a class="rentcamp-logo" href="index.php">
      <img src="logo.png" alt="RentCamp logo">
      <span class="brand">RentCamp</span>
    </a>
  </div>
  <div class="right">
    <a class="menu-link" href="index.php">Beranda</a>
    <a class="menu-link" href="alat.php">Alat</a>
    <a class="menu-link" href="sewa.php">Sewa</a>
    <a class="menu-link" href="penyewa.php">Data Penyewa</a>
    <a class="menu-link" href="tentang.php">Tentang</a>
    <?php if(!empty($_SESSION['user'])): ?>
      <a class="btn-ghost" href="logout.php">Logout (<?php echo htmlspecialchars(is_array($_SESSION['user'])?($_SESSION['user']['username']??$_SESSION['user']['nama']):$_SESSION['user']); ?>)</a>
    <?php else: ?>
      <a class="btn-ghost" href="login.php">Login</a>
      <a class="btn-ghost" href="register.php">Daftar</a>
    <?php endif; ?>
  </div>
</nav>
<div class="rentcamp-navbar-placeholder" aria-hidden="true"></div>