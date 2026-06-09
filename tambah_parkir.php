<?php
// [SOAL 4 - CRUD Create] + [SOAL 7 - Upload File]
session_start();
include 'koneksi.php';
requireLogin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // [SOAL 6 - Validasi]
    $plat     = strtoupper(sanitize($_POST['plat_nomor'] ?? ''));
    $lokasi   = intval($_POST['lokasi_id'] ?? 0);
    $jenis    = in_array($_POST['jenis']??'', ['motor','mobil','truk']) ? $_POST['jenis'] : '';
    $masuk    = sanitize($_POST['jam_masuk'] ?? '');
    $catatan  = sanitize($_POST['catatan'] ?? '');

    if (empty($plat))   $errors[] = 'Plat nomor wajib diisi.';
    if ($lokasi <= 0)   $errors[] = 'Pilih lokasi parkir.';
    if (empty($jenis))  $errors[] = 'Pilih jenis kendaraan.';
    if (empty($masuk))  $errors[] = 'Jam masuk wajib diisi.';

    // [SOAL 7 - Upload File]
    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext     = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $size    = $_FILES['foto']['size'];

        if (!in_array($ext, $allowed)) {
            $errors[] = 'Format foto harus JPG, JPEG, PNG, atau GIF.';
        } elseif ($size > 3 * 1024 * 1024) {
            $errors[] = 'Ukuran foto maksimal 3 MB.';
        } elseif ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Gagal upload foto.';
        } else {
            $foto = generateFilename($_FILES['foto']['name']);
            move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/$foto");
        }
    }

    if (empty($errors)) {
        $uid = $_SESSION['uid'];
        // [SOAL 1 - Function PHP] Hitung tarif otomatis
        $tarif = hitungTarif($jenis, $masuk);

        $stmt = $conn->prepare("INSERT INTO parkir (user_id,lokasi_id,plat_nomor,jenis_kendaraan,jam_masuk,foto,catatan,tarif,status) VALUES (?,?,?,?,?,?,?,?,'parkir')");
        $stmt->bind_param("iissssd", $uid, $lokasi, $plat, $jenis, $masuk, $foto, $catatan, $tarif);
        if ($stmt->execute()) {
            header("Location: parkir.php?msg=Data+parkir+berhasil+dicatat");
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data.';
        }
        $stmt->close();
    }
}

$lokasi_list = mysqli_query($conn, "SELECT * FROM lokasi ORDER BY nama_lokasi");
$now = date('Y-m-d\TH:i');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Catat Parkir — SmartParking</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-wrap">
  <?php include 'includes/navbar.php'; ?>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left">
        <div class="page-title">Catat Kendaraan Masuk</div>
        <div class="page-sub">Isi form data kendaraan yang parkir</div>
      </div>
      <div class="topbar-right">
        <a href="parkir.php" class="btn btn-outline">← Kembali</a>
      </div>
    </div>

    <div class="page-body">
      <?php if (!empty($errors)): ?>
      <div class="alert alert-danger fade-0">
        <span>⚠️</span>
        <div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
      </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <div class="grid-2 fade-0">
          <!-- KIRI -->
          <div style="display:flex; flex-direction:column; gap:18px;">
            <div class="card">
              <div class="card-header"><div class="card-title">📋 Informasi Kendaraan</div></div>
              <div class="card-body">
                <div class="form-group">
                  <label class="form-label">Plat Nomor *</label>
                  <div class="input-wrap">
                    <span class="input-icon">🔢</span>
                    <input type="text" name="plat_nomor" class="form-control"
                      placeholder="Contoh: D 1234 AB"
                      value="<?= htmlspecialchars($_POST['plat_nomor']??'') ?>"
                      style="text-transform:uppercase;" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Jenis Kendaraan *</label>
                  <!-- [SOAL 1 - Operator & Percabangan] -->
                  <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px;">
                    <?php
                    $jenis_opts = ['motor'=>['🛵','Motor'], 'mobil'=>['🚗','Mobil'], 'truk'=>['🚛','Truk']];
                    foreach ($jenis_opts as $val => [$ico, $lbl]):
                      $sel = ($_POST['jenis']??'motor')===$val;
                    ?>
                    <label style="cursor:pointer;">
                      <input type="radio" name="jenis" value="<?= $val ?>" <?= $sel?'checked':'' ?> style="display:none;" class="jenis-radio">
                      <div class="jenis-card" style="text-align:center; border:2px solid <?= $sel?'var(--primary)':'var(--border)' ?>; border-radius:8px; padding:12px 6px; transition:all 0.2s;">
                        <div style="font-size:24px;"><?= $ico ?></div>
                        <div style="font-size:13px; font-weight:600; margin-top:4px;"><?= $lbl ?></div>
                      </div>
                    </label>
                    <?php endforeach; ?>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Lokasi Parkir *</label>
                  <select name="lokasi_id" class="form-control" required>
                    <option value="">-- Pilih Lokasi --</option>
                    <?php while ($ll = mysqli_fetch_assoc($lokasi_list)): ?>
                    <option value="<?= $ll['id'] ?>" <?= ($_POST['lokasi_id']??'')==$ll['id']?'selected':'' ?>>
                      <?= htmlspecialchars($ll['nama_lokasi']) ?> (Kapasitas: <?= $ll['kapasitas'] ?>)
                    </option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label">Jam Masuk *</label>
                  <div class="input-wrap">
                    <span class="input-icon">🕐</span>
                    <input type="datetime-local" name="jam_masuk" class="form-control"
                      value="<?= htmlspecialchars($_POST['jam_masuk']??$now) ?>" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Catatan (opsional)</label>
                  <textarea name="catatan" class="form-control" placeholder="Catatan tambahan..."><?= htmlspecialchars($_POST['catatan']??'') ?></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- KANAN -->
          <div style="display:flex; flex-direction:column; gap:18px;">
            <!-- [SOAL 7 - Upload File] -->
            <div class="card">
              <div class="card-header"><div class="card-title">📷 Foto Kendaraan</div></div>
              <div class="card-body">
                <label class="upload-zone" for="fotoInput">
                  <input type="file" name="foto" id="fotoInput" accept="image/*">
                  <div class="upload-icon">📷</div>
                  <div class="upload-text">Klik atau drag foto kendaraan</div>
                  <div class="upload-hint">JPG, JPEG, PNG, GIF · Maks. 3 MB</div>
                  <div class="file-preview" id="fotoPreview" style="display:none; margin-top:12px;">
                    <span>📎</span>
                    <span class="fn"></span>
                  </div>
                </label>
                <div id="imgPreviewBox" style="margin-top:12px; display:none; text-align:center;">
                  <img id="imgPreview" style="max-width:100%; max-height:180px; border-radius:8px; border:1px solid var(--border);">
                </div>
              </div>
            </div>

            <!-- Info tarif otomatis -->
            <div class="card" style="border-color:rgba(0,230,118,0.2); background:var(--primary-bg);">
              <div class="card-body">
                <div style="font-size:12px; color:var(--primary); font-weight:700; text-transform:uppercase; letter-spacing:0.7px; margin-bottom:12px;">
                  ⚡ Info Tarif Otomatis
                </div>
                <!-- [SOAL 1 - Perulangan + Array] -->
                <?php
                $tarif_info = ['motor'=>2000, 'mobil'=>5000, 'truk'=>10000];
                foreach ($tarif_info as $jns => $harga): ?>
                <div style="display:flex; justify-content:space-between; padding:7px 0; border-bottom:1px solid rgba(0,230,118,0.1); font-size:13px;">
                  <span><?= $jns==='motor'?'🛵':($jns==='mobil'?'🚗':'🚛') ?> <?= ucfirst($jns) ?></span>
                  <span style="color:var(--warn); font-weight:600;"><?= formatRupiah($harga) ?>/jam</span>
                </div>
                <?php endforeach; ?>
                <div style="margin-top:12px; font-size:12px; color:var(--text-muted);">
                  Tarif dihitung otomatis saat kendaraan keluar.
                </div>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full btn-lg">
              🚗 Catat Kendaraan Masuk
            </button>
          </div>
        </div>
      </form>
    </div>
    <?php include 'includes/footer.php'; ?>
  </div>
</div>
<script>
// Jenis kendaraan toggle
document.querySelectorAll('.jenis-radio').forEach(radio => {
  radio.addEventListener('change', function() {
    document.querySelectorAll('.jenis-card').forEach(c => c.style.borderColor = 'var(--border)');
    if (this.checked) this.closest('label').querySelector('.jenis-card').style.borderColor = 'var(--primary)';
  });
});

// Upload preview
document.getElementById('fotoInput')?.addEventListener('change', function() {
  if (this.files[0]) {
    document.getElementById('fotoPreview').style.display = 'flex';
    document.querySelector('#fotoPreview .fn').textContent = this.files[0].name;
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('imgPreviewBox').style.display = 'block';
      document.getElementById('imgPreview').src = e.target.result;
    };
    reader.readAsDataURL(this.files[0]);
  }
});
</script>
</body></html>