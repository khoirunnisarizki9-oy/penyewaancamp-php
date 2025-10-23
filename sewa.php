<?php
session_start();
require 'helpers.php';

// Cek apakah user sudah login
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;
}

$items = get_items();
$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $tanggal_sewa = $_POST['tanggal_sewa'] ?? date('Y-m-d');
    $waktu_sewa = date('H:i:s'); // Simpan dengan detik untuk presisi
    $barang = $_POST['barang'] ?? [];
    $qty = $_POST['qty'] ?? [];
    $lama = $_POST['lama'] ?? [];
    $metode = $_POST['metode_bayar'] ?? '';
    
    $list = [];
    $total = 0;
    $max_lama = 0;
    
    foreach($barang as $i => $b){
        $id = intval($b);
        if($id <= 0) continue;
        
        // lookup item by id
        $name = '';
        $price = 0;
        foreach($items as $it){
            if(isset($it['id']) && intval($it['id']) === $id){
                $name = $it['name'];
                $price = $it['price'];
                break;
            }
        }
        
        if(!$name) continue; // skip jika barang tidak ditemukan
        
        $q = intval($qty[$i] ?? 1);
        $l = intval($lama[$i] ?? 1);
        if($l > $max_lama) $max_lama = $l;
        $sub = $price * $q * $l;
        $list[] = [
            'id' => $id,
            'barang' => $name,
            'harga' => $price,
            'qty' => $q,
            'lama' => $l,
            'subtotal' => $sub
        ];
        $total += $sub;
    }
    
    if(count($list) > 0){
        // Hitung tanggal kembali
        $tanggal_kembali = date('Y-m-d', strtotime($tanggal_sewa . ' + ' . $max_lama . ' days'));
        
        // Baca data penyewa dari JSON
        $all_penyewa = read_penyewa();
        
        $all_penyewa[] = [
            'nik' => $_SESSION['user']['nik'] ?? '0000000000',
            'nama' => $_SESSION['user']['nama'] ?? 'Tamu',
            'tanggal_sewa' => $tanggal_sewa,
            'waktu_sewa' => $waktu_sewa,
            'tanggal_kembali' => $tanggal_kembali,
            'barang' => $list,
            'total' => $total,
            'metode_bayar' => $metode
        ];
        
        // Simpan ke JSON
        write_penyewa($all_penyewa);
        
        header('Location: penyewa.php');
        exit;
    } else {
        $message = '❌ Pilih minimal 1 barang!';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Form Sewa - RentCamp</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'nav_simple.php'; ?>

<div class="container">
  <div class="card">
    <h2>📝 Form Sewa Alat Camping</h2>
    
    <div class="user-info">
      <p><strong>Nama:</strong> <?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Tamu') ?></p>
      <p><strong>NIK:</strong> <?= htmlspecialchars($_SESSION['user']['nik'] ?? '') ?></p>
    </div>
    
    <?php if($message): ?>
      <p class="error-message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    
    <form method="post" id="form-sewa">
      <div id="barang-list">
        <div class="barang-row">
          <div class="form-group">
            <label>Pilih Alat</label>
            <select name="barang[]" required class="form-select">
              <option value="">-- Pilih Alat --</option>
              <?php foreach($items as $it): ?>
                <option value="<?= intval($it['id']) ?>">
                  <?= htmlspecialchars($it['name']) ?> - Rp <?= number_format($it['price']) ?>/hari
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="qty[]" value="1" min="1" required class="form-input">
          </div>
          
          <div class="form-group">
            <label>Lama (hari)</label>
            <input type="number" name="lama[]" value="1" min="1" required class="form-input">
          </div>
          
          <div class="form-group">
            <label>&nbsp;</label>
            <button type="button" class="btn btn-danger btn-small" onclick="removeRow(this)">Hapus</button>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="button" class="btn btn-secondary" id="add-barang">➕ Tambah Barang</button>
      </div>

      <div class="form-group">
        <label>Tanggal Sewa</label>
        <input type="date" name="tanggal_sewa" required class="form-input" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>">
      </div>

      <div class="form-group">
        <label>Metode Pembayaran</label>
        <select name="metode_bayar" required class="form-select">
          <option value="">-- Pilih Metode --</option>
          <option value="dana">💳 Dana</option>
          <option value="bca">🏦 BCA</option>
          <option value="cod">💵 COD (Cash on Delivery)</option>
        </select>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">✅ Submit Sewa</button>
      </div>
    </form>
  </div>
</div>

<script>
function removeRow(btn){
  var row = btn.closest('.barang-row');
  if(!row) return;
  var parent = document.getElementById('barang-list');
  if(parent.querySelectorAll('.barang-row').length > 1){
    parent.removeChild(row);
  } else {
    // reset first row
    row.querySelector('select').selectedIndex = 0;
    row.querySelectorAll('input').forEach(function(i){ i.value = 1; });
  }
}

document.getElementById('add-barang')?.addEventListener('click', function(){
  var list = document.getElementById('barang-list');
  var first = list.querySelector('.barang-row');
  if(!first) return;
  var clone = first.cloneNode(true);
  clone.querySelectorAll('input').forEach(function(i){ i.value = 1; });
  clone.querySelector('select').selectedIndex = 0;
  list.appendChild(clone);
});
</script>

</body>
</html>