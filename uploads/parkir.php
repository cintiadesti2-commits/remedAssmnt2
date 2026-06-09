<?php
// [SOAL 4 - CRUD Read] + [SOAL 12 - Routing GET filter]
session_start();
include 'koneksi.php';
requireLogin();

// Filter GET
$filter_status = sanitize($_GET['status'] ?? '');
$filter_jenis  = sanitize($_GET['jenis'] ?? '');
$filter_lokasi = intval($_GET['lokasi_id'] ?? 0);

$where = "1=1";
if ($filter_status) $where .= " AND p.status = '$filter_status'";
if ($filter_jenis)  $where .= " AND p.jenis_kendaraan = '$filter_jenis'";
if ($filter_lokasi) $where .= " AND p.lokasi_id = $filter_lokasi";

$data = mysqli_query($conn, "
  SELECT p.*, l.nama_lokasi, u.username
  FROM parkir p
  JOIN lokasi l ON p.lokasi_id = l.id
  JOIN users u ON p.user_id = u.id
  WHERE $where
  ORDER BY p.created_at DESC
");

$lokasi_list = mysqli_query($conn, "SELECT * FROM lokasi ORDER BY nama_lokasi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Data Parkir — SmartParking</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-wrap">
  <?php include 'includes/navbar.php'; ?>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left">
        <div class="page-title">Data Parkir</div>
        <div class="page-sub"><?= mysqli_num_rows($data) ?> data ditemukan</div>
      </div>
      <div class="topbar-right">
        <a href="tambah_parkir.php" class="btn btn-primary">➕ Catat Kendaraan</a>
      </div>
    </div>

    <div class="page-body">
      <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success fade-0" data-hide>✅ <?= htmlspecialchars($_GET['msg']) ?></div>
      <?php endif; ?>

      <!-- Filter -->
      <div class="card fade-0 mb-3" style="margin-bottom:20px;">
        <div class="card-body" style="padding:16px 22px;">
          <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
            <div>
              <label class="form-label">Status</label>
              <select name="status" class="form-control" style="width:140px;">
                <option value="">Semua</option>
                <option value="parkir" <?= $filter_status==='parkir'?'selected':'' ?>>🟢 Parkir</option>
                <option value="keluar" <?= $filter_status==='keluar'?'selected':'' ?>>⚫ Keluar</option>
              </select>
            </div>
            <div>
              <label class="form-label">Jenis</label>
              <select name="jenis" class="form-control" style="width:140px;">
                <option value="">Semua</option>
                <option value="motor" <?= $filter_jenis==='motor'?'selected':'' ?>>🛵 Motor</option>
                <option value="mobil" <?= $filter_jenis==='mobil'?'selected':'' ?>>🚗 Mobil</option>
                <option value="truk" <?= $filter_jenis==='truk'?'selected':'' ?>>🚛 Truk</option>
              </select>
            </div>
            <div>
              <label class="form-label">Lokasi</label>
              <select name="lokasi_id" class="form-control" style="width:180px;">
                <option value="">Semua Lokasi</option>
                <?php mysqli_data_seek($lokasi_list, 0); while ($ll=mysqli_fetch_assoc($lokasi_list)): ?>
                <option value="<?= $ll['id'] ?>" <?= $filter_lokasi==$ll['id']?'selected':'' ?>>
                  <?= htmlspecialchars($ll['nama_lokasi']) ?>
                </option>
                <?php endwhile; ?>
              </select>
            </div>
            <button type="submit" class="btn btn-outline">🔍 Filter</button>
            <?php if ($filter_status || $filter_jenis || $filter_lokasi): ?>
            <a href="parkir.php" class="btn btn-outline">✕ Reset</a>
            <?php endif; ?>
          </form>
        </div>
      </div>

      <!-- Tabel -->
      <div class="card fade-1">
        <div class="card-header">
          <div class="card-title">🚘 Daftar Transaksi Parkir</div>
        </div>
        <?php if (mysqli_num_rows($data) === 0): ?>
        <div class="empty-state">
          <div class="empty-icon">🔍</div>
          <div class="empty-title">Tidak ada data</div>
          <div class="empty-desc">Coba ubah filter atau tambah data baru</div>
          <a href="tambah_parkir.php" class="btn btn-primary">Catat Kendaraan</a>
        </div>
        <?php else: ?>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>#</th>
                <th>Plat Nomor</th>
                <th>Lokasi</th>
                <th>Jenis</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Durasi</th>
                <th>Tarif</th>
                <th>Status</th>
                <th>Foto</th>
                <th style="text-align:center;">Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php $i=1; mysqli_data_seek($data,0); while ($r = mysqli_fetch_assoc($data)): ?>
              <tr>
                <td class="text-muted text-sm"><?= $i++ ?></td>
                <td>
                  <div style="font-family:'Rajdhani',sans-serif; font-size:16px; font-weight:700; color:var(--primary);">
                    <?= htmlspecialchars($r['plat_nomor']) ?>
                  </div>
                  <div class="text-xs text-muted"><?= htmlspecialchars($r['username']) ?></div>
                </td>
                <td><span class="badge badge-blue"><?= htmlspecialchars($r['nama_lokasi']) ?></span></td>
                <td><?= $r['jenis_kendaraan']==='motor'?'🛵':($r['jenis_kendaraan']==='mobil'?'🚗':'🚛') ?> <?= ucfirst($r['jenis_kendaraan']) ?></td>
                <td class="text-sm"><?= formatTanggal($r['jam_masuk']) ?></td>
                <td class="text-sm"><?= $r['jam_keluar'] ? formatTanggal($r['jam_keluar']) : '<span class="text-muted">—</span>' ?></td>
                <td class="text-sm"><?= hitungDurasi($r['jam_masuk'], $r['jam_keluar']) ?></td>
                <td><?= $r['tarif']>0 ? '<span style="color:var(--warn);font-weight:600;">'.formatRupiah($r['tarif']).'</span>' : '<span class="text-muted">—</span>' ?></td>
                <td><?= statusBadge($r['status']) ?></td>
                <td>
                  <?php if ($r['foto']): ?>
                  <a href="uploads/<?= htmlspecialchars($r['foto']) ?>" target="_blank">
                    <img src="uploads/<?= htmlspecialchars($r['foto']) ?>" style="width:38px;height:38px;object-fit:cover;border-radius:6px;border:1px solid var(--border);">
                  </a>
                  <?php else: echo '<span class="text-muted">—</span>'; endif; ?>
                </td>
                <td style="text-align:center; white-space:nowrap;">
                  <a href="edit_parkir.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warn" title="Edit">✏️</a>
                  <button onclick="hapus('hapus_parkir.php?id=<?= $r['id'] ?>', 'Hapus data plat <?= htmlspecialchars(addslashes($r['plat_nomor'])) ?>?')"
                    class="btn btn-sm btn-danger" title="Hapus">🗑️</button>
                </td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php include 'includes/footer.php'; ?>
  </div>
</div>
</body></html>