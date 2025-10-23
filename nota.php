<?php
session_start();
require 'helpers.php';

// Baca data dari JSON
$all = read_penyewa();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if(!isset($all[$id])){
    echo '<p>Data tidak ditemukan.</p>'; 
    exit;
}

$p = $all[$id];

// Waktu otomatis saat ini (untuk tampilan nota)
$tanggal_sekarang = date('Y-m-d');

// Data dari penyewaan
$tanggal_sewa = $p['tanggal_sewa'] ?? $p['tanggal'] ?? date('Y-m-d');
$tanggal_kembali = $p['tanggal_kembali'] ?? date('Y-m-d', strtotime($tanggal_sewa . ' + 1 day'));

// Format tanggal Indonesia
function format_tanggal_indonesia($tanggal){
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $split = explode('-', $tanggal);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

// metode mapping
$metode_text = '-';
$metode_instruksi = '';
if(!empty($p['metode_bayar'])){
  if($p['metode_bayar'] === 'dana'){
    $metode_text = 'Dana - 0882005907958';
    $metode_instruksi = 'Silakan transfer ke nomor Dana di atas dan print bukti pembayaran.';
  } else if($p['metode_bayar'] === 'bca'){
    $metode_text = 'BCA - 394-071-8979 (a.n Rizki Khoirunnisa)';
    $metode_instruksi = 'Silakan transfer ke rekening BCA di atas dan print bukti pembayaran.';
  } else if($p['metode_bayar'] === 'cod'){
    $metode_text = 'COD (Cash on Delivery)';
    $metode_instruksi = 'Siapkan uang pas saat pengambilan barang.';
  }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Nota Penyewaan - RentCamp</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav_simple.php'; ?>

<div class="container">
  <div class="nota-wrap card">
    <div class="nota-header">
      <img src="logo.png" alt="RentCamp" style="height: 60px; margin-bottom: 10px;">
      <h2>🧾 NOTA PENYEWAAN</h2>
      <p class="nota-subtitle">RentCamp - Sewa Alat Camping</p>
      <p class="nota-subtitle">Jl. Raya Petualangan No. 88, Kadipiro, Surakarta</p>
      <p class="nota-subtitle">Telp: 0882-0082-36358 / 0882-0059-07958</p>
      <div class="current-time">
        Dicetak pada: <?= format_tanggal_indonesia($tanggal_sekarang) ?>
      </div>
    </div>
    
    <div class="nota-info">
      <div class="info-row">
        <div class="info-label">Nama Penyewa:</div>
        <div class="info-value"><strong><?= htmlspecialchars($p['nama'] ?? '') ?></strong></div>
      </div>
      <div class="info-row">
        <div class="info-label">NIK:</div>
        <div class="info-value"><?= htmlspecialchars($p['nik'] ?? '') ?></div>
      </div>
      <div class="info-row">
        <div class="info-label">Tanggal Sewa:</div>
        <div class="info-value">
          <strong><?= format_tanggal_indonesia($tanggal_sewa) ?></strong>
        </div>
      </div>
      <div class="info-row">
        <div class="info-label">Tanggal Kembali:</div>
        <div class="info-value"><strong><?= format_tanggal_indonesia($tanggal_kembali) ?></strong></div>
      </div>
      <div class="info-row">
        <div class="info-label">Metode Pembayaran:</div>
        <div class="info-value"><?= htmlspecialchars($metode_text) ?></div>
      </div>
    </div>
    
    <div class="table-wrapper">
      <table class="nota-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Lama Sewa</th>
            <th>Harga/Hari</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; foreach($p['barang'] as $b): ?>
          <tr>
            <td style="text-align:center;"><?= $no++ ?></td>
            <td><?= htmlspecialchars($b['barang']) ?></td>
            <td style="text-align:center;"><?= intval($b['qty']) ?> unit</td>
            <td style="text-align:center;"><?= intval($b['lama']) ?> hari</td>
            <td style="text-align:right;">Rp <?= number_format($b['harga']) ?></td>
            <td style="text-align:right;"><strong>Rp <?= number_format($b['subtotal']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="total-row">
            <td colspan="5" style="text-align:right;"><strong>GRAND TOTAL:</strong></td>
            <td style="text-align:right;"><strong>Rp <?= number_format($p['total'] ?? 0) ?></strong></td>
          </tr>
        </tfoot>
      </table>
    </div>
    
    <div class="nota-footer">
      <p><strong>⚠️ CATATAN PENTING:</strong></p>
      <ul>
        <li><strong>Jaminan:</strong> Wajib membawa 1 jaminan berupa KTP, Kartu Pelajar, atau identitas resmi lainnya saat pengambilan barang.</li>
        <li><strong>Nota:</strong> Nota ini HARUS dibawa saat pengambilan barang sebagai bukti penyewaan yang sah.</li>
        <li><strong>Pembayaran Non-Tunai:</strong> <?= $metode_instruksi ?></li>
        <li><strong>Pengembalian:</strong> Barang harus dikembalikan paling lambat tanggal <strong><?= format_tanggal_indonesia($tanggal_kembali) ?></strong>.</li>
        <li><strong>Tanggung Jawab:</strong> Kerusakan atau kehilangan barang menjadi tanggung jawab penyewa sepenuhnya.</li>
        <li><strong>Denda Keterlambatan:</strong> Keterlambatan pengembalian dikenakan denda 20% dari harga sewa per hari.</li>
      </ul>
    </div>
    
    <div class="signature-section">
      <div class="signature-box">
        <p><strong>Penyewa</strong></p>
        <div class="signature-line"></div>
        <p class="signature-name"><?= htmlspecialchars($p['nama'] ?? '') ?></p>
      </div>
      <div class="signature-box">
        <p><strong>Admin RentCamp</strong></p>
        <div class="signature-line"></div>
        <p class="signature-name">( _________________ )</p>
      </div>
    </div>
    
    <div class="nota-footer-info">
      <p style="text-align: center; margin-top: 20px; font-size: 12px; color: #666;">
        Terima kasih telah mempercayai RentCamp untuk petualangan Anda!<br>
        Simpan nota ini dengan baik sebagai bukti penyewaan.
      </p>
    </div>
    
    <div class="no-print" style="margin-top:18px; display:flex; gap:10px; justify-content: center;">
      <a class="btn btn-secondary" href="penyewa.php">⬅️ Kembali</a>
      <button class="btn btn-primary" onclick="window.print()">🖨️ Cetak Nota</button>
    </div>
  </div>
</div>

</body>
</html>