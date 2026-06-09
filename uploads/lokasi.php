<?php
session_start();
include 'koneksi.php';
requireLogin();

$errors = []; $success = '';

// Tambah
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['aksi']) && $_POST['aksi']==='tambah') {
    $nama    = sanitize($_POST['nama_lokasi']??'');
    $kap     = intval($_POST['kapasitas']??0);
    $lantai  = sanitize($_POST['lantai']??'');
    $deskripsi = sanitize($_POST['deskripsi']??'');
    if (empty($nama))  $errors[] = 'Nama lokasi wajib diisi.';
    if ($kap <= 0)     $errors[] = 'Kapasitas harus lebih dari 0.';
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO lokasi (nama_lokasi,kapasitas,lantai,deskripsi) VALUES (?,?,?,?)");
        $stmt->bind_param("siss", $nama,$kap,$lantai,$deskripsi);
        $stmt->execute() ? $success='Lokasi berhasil ditambahkan!' : $errors[]='Gagal menambah lokasi.';
        $stmt->close();
    }
}

// Edit
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['aksi']) && $_POST['aksi']==='edit') {
    $id_e = intval($_POST['id']??0);
    $nama  = sanitize($_POST['nama_lokasi']??'');
    $kap   = intval($_POST['kapasitas']??0);
    $lantai = sanitize($_POST['lantai']??'');
    $deskripsi = sanitize($_POST['deskripsi']??'');
    if ($id_e>0 && !empty($nama) && $kap>0) {
        $stmt = $conn->prepare("UPDATE lokasi SET nama_lokasi=?,kapasitas=?,lantai=?,deskripsi=? WHERE id=?");
        $stmt->bind_param("sissi",$nama,$kap,$lantai,$deskripsi,$id_e);
        $stmt->execute() ? $success='Lokasi berhasil diperbarui!' : $errors[]='Gagal update.';
    }
}

// Hapus
if (isset($_GET['hapus'])) {
    $id_h = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM lokasi WHERE id=$id_h");
    header("Location: lokasi.php?msg=Lokasi+dihapus"); exit;
}

$lokasi_list = mysqli_query($conn, "
  SELECT l.*, COUNT(p.id) AS total_parkir
  FROM lokasi l
  LEFT JOIN parkir p ON p.lokasi_id=l.id AND p.status='parkir'
  GROUP BY l.id ORDER BY l.nama_lokasi
");

// Edit mode
$edit_row = null;
if (isset($_GET['edit'])) {
    $edit_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lokasi WHERE id=".intval($_GET['edit'])." LIMIT 1"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Lokasi Parkir — SmartParking</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-wrap">
  <?php include 'includes/navbar.php'; ?>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left">
        <div class="page-title">Manajemen Lokasi</div>
        <div class="page-sub">Kelola area parkir yang tersedia</div>
      </div>
    </div>
    <div class="page-body">
      <?php if ($success): ?><div class="alert alert-success fade-0" data-hide>✅ <?= $success ?></div><?php endif; ?>
      <?php if (isset($_GET['msg'])): ?><div class="alert alert-success fade-0" data-hide>✅ <?= htmlspecialchars($_GET['msg']) ?></div><?php endif; ?>
      <?php if (!empty($errors)): ?><div class="alert alert-danger fade-0">⚠️ <?= implode('<br>', $errors) ?></div><?php endif; ?>

      <div class="grid-2">
        <!-- Form -->
        <div class="card fade-0">
          <div class="card-header">
            <div class="card-title"><?= $edit_row ? '✏️ Edit Lokasi' : '➕ Tambah Lokasi' ?></div>
          </div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="aksi" value="<?= $edit_row ? 'edit' : 'tambah' ?>">
              <?php if ($edit_row): ?><input type="hidden" name="id" value="<?= $edit_row['id'] ?>"><?php endif; ?>
              <div class="form-group">
                <label class="form-label">Nama Lokasi *</label>
                <input type="text" name="nama_lokasi" class="form-control"
                  value="<?= htmlspecialchars($edit_row['nama_lokasi']??$_POST['nama_lokasi']??'') ?>"
                  placeholder="Contoh: Parkir Gedung C" required>
              </div>
              <div class="grid-2">
                <div class="form-group">
                  <label class="form-label">Kapasitas *</label>
                  <input type="number" name="kapasitas" class="form-control" min="1"
                    value="<?= $edit_row['kapasitas']??$_POST['kapasitas']??'' ?>" placeholder="50" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Lantai</label>
                  <input type="text" name="lantai" class="form-control"
                    value="<?= htmlspecialchars($edit_row['lantai']??$_POST['lantai']??'') ?>" placeholder="B1">
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" placeholder="Keterangan tambahan..."><?= htmlspecialchars($edit_row['deskripsi']??$_POST['deskripsi']??'') ?></textarea>
              </div>
              <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary btn-full">
                  <?= $edit_row ? '💾 Simpan Perubahan' : '➕ Tambah Lokasi' ?>
                </button>
                <?php if ($edit_row): ?>
                <a href="lokasi.php" class="btn btn-outline">Batal</a>
                <?php endif; ?>
              </div>
            </form>
          </div>
        </div>

        <!-- List -->
        <div class="card fade-1">
          <div class="card-header"><div class="card-title">📍 Daftar Lokasi</div></div>
          <div class="table-wrap">
            <table class="table">
              <thead>
                <tr><th>Nama Lokasi</th><th>Kapasitas</th><th>Aktif</th><th>Lantai</th><th style="text-align:center;">Aksi</th></tr>
              </thead>
              <tbody>
              <?php while ($ll = mysqli_fetch_assoc($lokasi_list)): ?>
              <tr>
                <td><strong><?= htmlspecialchars($ll['nama_lokasi']) ?></strong>
                  <?php if ($ll['deskripsi']): ?><div class="text-xs text-muted"><?= htmlspecialchars($ll['deskripsi']) ?></div><?php endif; ?>
                </td>
                <td><span class="badge badge-blue"><?= $ll['kapasitas'] ?></span></td>
                <td>
                  <?php $pct = $ll['kapasitas']>0 ? round($ll['total_parkir']/$ll['kapasitas']*100) : 0; ?>
                  <span class="badge <?= $pct>=90?'badge-red':($pct>=60?'badge-yellow':'badge-green') ?>">
                    <?= $ll['total_parkir'] ?>/<?= $ll['kapasitas'] ?>
                  </span>
                </td>
                <td class="text-muted text-sm"><?= $ll['lantai']??'—' ?></td>
                <td style="text-align:center; white-space:nowrap;">
                  <a href="lokasi.php?edit=<?= $ll['id'] ?>" class="btn btn-sm btn-warn">✏️</a>
                  <button onclick="hapus('lokasi.php?hapus=<?= $ll['id'] ?>', 'Hapus lokasi <?= htmlspecialchars(addslashes($ll['nama_lokasi'])) ?>?')"
                    class="btn btn-sm btn-danger">🗑️</button>
                </td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <?php include 'includes/footer.php'; ?>
  </div>
</div>
</body></html>