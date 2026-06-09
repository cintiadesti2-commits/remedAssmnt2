<?php
// [SOAL 4 - CRUD Update] + [SOAL 12 - GET id]
session_start();
include 'koneksi.php';
requireLogin();

// [SOAL 7 - Routing GET] Ambil id dari URL
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: parkir.php"); exit; }

$row = mysqli_fetch_assoc(mysqli_query($conn, "
  SELECT p.*, l.nama_lokasi FROM parkir p
  JOIN lokasi l ON p.lokasi_id=l.id
  WHERE p.id=$id LIMIT 1
"));
if (!$row) { header("Location: parkir.php?error=Data+tidak+ditemukan"); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plat    = strtoupper(sanitize($_POST['plat_nomor'] ?? ''));
    $lokasi  = intval($_POST['lokasi_id'] ?? 0);
    $jenis   = in_array($_POST['jenis']??'', ['motor','mobil','truk']) ? $_POST['jenis'] : '';
    $masuk   = sanitize($_POST['jam_masuk'] ?? '');
    $keluar  = sanitize($_POST['jam_keluar'] ?? '') ?: null;
    $status  = in_array($_POST['status']??'', ['parkir','keluar']) ? $_POST['status'] : 'parkir';
    $catatan = sanitize($_POST['catatan'] ?? '');

    if (empty($plat))  $errors[] = 'Plat nomor wajib diisi.';
    if ($lokasi <= 0)  $errors[] = 'Pilih lokasi parkir.';
    if (empty($jenis)) $errors[] = 'Pilih jenis kendaraan.';
    if (empty($masuk)) $errors[] = 'Jam masuk wajib diisi.';

    // [SOAL 7 - Upload] File baru (opsional)
    $foto = $row['foto']; // Default: foto lama
    if (!empty($_FILES['foto']['name'])) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Format foto harus JPG, JPEG, PNG, atau GIF.';
        } elseif ($_FILES['foto']['size'] > 3*1024*1024) {
            $errors[] = 'Ukuran foto maks 3 MB.';
        } else {
            // Hapus foto lama jika ada
            if ($row['foto'] && file_exists("uploads/{$row['foto']}")) {
                unlink("uploads/{$row['foto']}");
            }
            $foto = generateFilename($_FILES['foto']['name']);
            move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/$foto");
        }
    }

    if (empty($errors)) {
        // Hitung tarif
        $tarif = $keluar ? hitungTarif($jenis, $masuk, $keluar) : 0;

        $stmt = $conn->prepare("UPDATE parkir SET lokasi_id=?,plat_nomor=?,jenis_kendaraan=?,jam_masuk=?,jam_keluar=?,status=?,foto=?,catatan=?,tarif=? WHERE id=?");
        $stmt->bind_param("isssssssdi", $lokasi,$plat,$jenis,$masuk,$keluar,$status,$foto,$catatan,$tarif,$id);
        if ($stmt->execute()) {
            header("Location: parkir.php?msg=Data+parkir+berhasil+diperbarui");
            exit;
        } else {
            $errors[] = 'Gagal memperbarui data.';
        }
        $stmt->close();
    }
} else {
    // Isi form dengan data lama
    $_POST = $row;
}

$lokasi_list = mysqli_query($conn, "SELECT * FROM lokasi ORDER BY nama_lokasi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Edit Parkir — SmartParking</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-wrap">
  <?php include 'includes/navbar.php'; ?>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left">
        <div class="page-title">Edit Data Parkir</div>
        <div class="page-sub">Plat: <strong style="color:var(--primary)"><?= htmlspecialchars($row['plat_nomor']) ?></strong></div>
      </div>
      <div class="topbar-right">
        <a href="parkir.php" class="btn btn-outline">← Kembali</a>
      </div>
    </div>

    <div class="page-body">
      <?php if (!empty($errors)): ?>
      <div class="alert alert-danger fade-0">
        ⚠️ <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
      </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <div class="grid-2 fade-0">
          <div style="display:flex; flex-direction:column; gap:18px;">
            <div class="card">
              <div class="card-header"><div class="card-title">📋 Data Kendaraan</div></div>
              <div class="card-body">
                <div class="form-group">
                  <label class="form-label">Plat Nomor *</label>
                  <input type="text" name="plat_nomor" class="form-control"
                    value="<?= htmlspecialchars($_POST['plat_nomor']??'') ?>" style="text-transform:uppercase;" required>
                </div>

                <div class="form-group">
                  <label class="form-label">Jenis Kendaraan *</label>
                  <select name="jenis" class="form-control">
                    <option value="motor" <?= ($_POST['jenis_kendaraan']??$_POST['jenis']??'')==='motor'?'selected':'' ?>>🛵 Motor</option>
                    <option value="mobil" <?= ($_POST['jenis_kendaraan']??$_POST['jenis']??'')==='mobil'?'selected':'' ?>>🚗 Mobil</option>
                    <option value="truk"  <?= ($_POST['jenis_kendaraan']??$_POST['jenis']??'')==='truk'?'selected':'' ?>>🚛 Truk</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label">Lokasi *</label>
                  <select name="lokasi_id" class="form-control" required>
                    <?php while ($ll = mysqli_fetch_assoc($lokasi_list)): ?>
                    <option value="<?= $ll['id'] ?>" <?= ($_POST['lokasi_id']??'')==$ll['id']?'selected':'' ?>>
                      <?= htmlspecialchars($ll['nama_lokasi']) ?>
                    </option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <div class="grid-2">
                  <div class="form-group">
                    <label class="form-label">Jam Masuk *</label>
                    <input type="datetime-local" name="jam_masuk" class="form-control"
                      value="<?= date('Y-m-d\TH:i', strtotime($_POST['jam_masuk']??'now')) ?>" required>
                  </div>
                  <div class="form-group">
                    <label class="form-label">Jam Keluar</label>
                    <input type="datetime-local" name="jam_keluar" class="form-control"
                      value="<?= $_POST['jam_keluar'] ? date('Y-m-d\TH:i', strtotime($_POST['jam_keluar'])) : '' ?>">
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-control">
                    <option value="parkir" <?= ($_POST['status']??'')==='parkir'?'selected':'' ?>>🟢 Masih Parkir</option>
                    <option value="keluar" <?= ($_POST['status']??'')==='keluar'?'selected':'' ?>>⚫ Sudah Keluar</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label">Catatan</label>
                  <textarea name="catatan" class="form-control"><?= htmlspecialchars($_POST['catatan']??'') ?></textarea>
                </div>
              </div>
            </div>
          </div>

          <div style="display:flex; flex-direction:column; gap:18px;">
            <div class="card">
              <div class="card-header"><div class="card-title">📷 Foto Kendaraan</div></div>
              <div class="card-body">
                <?php if ($row['foto']): ?>
                <div style="margin-bottom:14px; text-align:center;">
                  <div class="text-xs text-muted mb-2">Foto saat ini:</div>
                  <img src="uploads/<?= htmlspecialchars($row['foto']) ?>"
                    style="max-width:100%; max-height:160px; border-radius:8px; border:1px solid var(--border);">
                </div>
                <?php endif; ?>
                <label class="upload-zone" for="fotoEdit">
                  <input type="file" name="foto" id="fotoEdit" accept="image/*">
                  <div class="upload-icon">📷</div>
                  <div class="upload-text">Klik untuk ganti foto</div>
                  <div class="upload-hint">JPG, PNG, GIF · Maks 3 MB · Kosongkan jika tidak ingin mengganti</div>
                  <div class="file-preview" id="fotoPreview" style="display:none; margin-top:10px;">
                    <span>📎</span><span class="fn"></span>
                  </div>
                </label>
              </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg">💾 Simpan Perubahan</button>
            <a href="parkir.php" class="btn btn-outline btn-full">Batal</a>
          </div>
        </div>
      </form>
    </div>
    <?php include 'includes/footer.php'; ?>
  </div>
</div>
</body></html>