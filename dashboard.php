<?php
// [SOAL 9 - Dashboard]
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

// [SOAL 2 - Query MySQL] Statistik
$total_parkir  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM parkir"))['c'];
$sedang_parkir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM parkir WHERE status='parkir'"))['c'];
$sudah_keluar  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM parkir WHERE status='keluar'"))['c'];
$total_lokasi  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM lokasi"))['c'];

// Pendapatan hari ini
$pend = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(tarif),0) AS total FROM parkir WHERE DATE(created_at)=CURDATE() AND status='keluar'"))['total'];

// Kendaraan per jenis
$per_jenis = mysqli_query($conn, "SELECT jenis_kendaraan, COUNT(*) AS c FROM parkir WHERE status='parkir' GROUP BY jenis_kendaraan");

// 10 data terbaru
$recent = mysqli_query($conn, "
  SELECT p.*, l.nama_lokasi, u.username
  FROM parkir p
  JOIN lokasi l ON p.lokasi_id = l.id
  JOIN users u ON p.user_id = u.id
  ORDER BY p.created_at DESC LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard — SmartParking</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-wrap">
  <?php include 'includes/navbar.php'; ?>

  <div class="main">
    <!-- TOPBAR -->
    <div class="topbar">
      <div class="topbar-left">
        <div class="page-title">Dashboard</div>
        <div class="page-sub">👋 Halo, <?= htmlspecialchars($_SESSION['user']) ?> · <?= date('l, d M Y') ?></div>
      </div>
      <div class="topbar-right">
        <div class="live-dot">LIVE MONITORING</div>
        <a href="tambah_parkir.php" class="btn btn-primary">➕ Catat Parkir</a>
      </div>
    </div>

    <div class="page-body">

      <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success fade-0" data-hide>✅ <?= htmlspecialchars($_GET['msg']) ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger fade-0" data-hide>⚠️ <?= htmlspecialchars($_GET['error']) ?></div>
      <?php endif; ?>

      <!-- STAT CARDS -->
      <div class="stats-grid">
        <div class="stat-card green fade-0">
          <div class="stat-icon">🚘</div>
          <div class="stat-num"><?= $sedang_parkir ?></div>
          <div class="stat-lbl">Sedang Parkir</div>
        </div>
        <div class="stat-card blue fade-1">
          <div class="stat-icon">📋</div>
          <div class="stat-num"><?= $total_parkir ?></div>
          <div class="stat-lbl">Total Transaksi</div>
        </div>
        <div class="stat-card yellow fade-2">
          <div class="stat-icon">💰</div>
          <div class="stat-num" style="font-size:22px;"><?= formatRupiah($pend) ?></div>
          <div class="stat-lbl">Pendapatan Hari Ini</div>
        </div>
        <div class="stat-card red fade-3">
          <div class="stat-icon">📍</div>
          <div class="stat-num"><?= $total_lokasi ?></div>
          <div class="stat-lbl">Total Lokasi</div>
        </div>
      </div>

      <div class="grid-2 mb-3">
        <!-- Kendaraan aktif per jenis -->
        <div class="card fade-1">
          <div class="card-header">
            <div class="card-title">🚗 Kendaraan Aktif per Jenis</div>
          </div>
          <div class="card-body">
            <?php
            $jmap = ['motor'=>'🛵 Motor','mobil'=>'🚗 Mobil','truk'=>'🚛 Truk'];
            $jenisRows = [];
            while ($jr = mysqli_fetch_assoc($per_jenis)) $jenisRows[$jr['jenis_kendaraan']] = $jr['c'];
            foreach ($jmap as $k => $lbl):
              $cnt = $jenisRows[$k] ?? 0;
              $pct = $sedang_parkir > 0 ? round($cnt/$sedang_parkir*100) : 0;
            ?>
            <div style="margin-bottom:16px;">
              <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                <span style="font-size:14px;"><?= $lbl ?></span>
                <span style="font-family:'Rajdhani',sans-serif; font-size:16px; font-weight:700; color:var(--primary);"><?= $cnt ?></span>
              </div>
              <div style="background:var(--bg3); border-radius:4px; height:6px; overflow:hidden;">
                <div style="background:var(--primary); height:100%; width:<?= $pct ?>%; border-radius:4px; transition:width 1s ease;"></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Ringkasan status -->
        <div class="card fade-2">
          <div class="card-header">
            <div class="card-title">📊 Ringkasan Status</div>
          </div>
          <div class="card-body">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; text-align:center;">
              <div style="background:var(--primary-bg); border:1px solid rgba(0,230,118,0.2); border-radius:10px; padding:20px;">
                <div style="font-family:'Rajdhani',sans-serif; font-size:36px; font-weight:700; color:var(--primary);"><?= $sedang_parkir ?></div>
                <div style="font-size:12px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px;">Parkir</div>
              </div>
              <div style="background:var(--surface); border:1px solid var(--border); border-radius:10px; padding:20px;">
                <div style="font-family:'Rajdhani',sans-serif; font-size:36px; font-weight:700; color:var(--text-muted);"><?= $sudah_keluar ?></div>
                <div style="font-size:12px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px;">Keluar</div>
              </div>
            </div>
            <div style="margin-top:20px; padding:14px; background:var(--bg3); border-radius:8px;">
              <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Total semua waktu</div>
              <div style="font-family:'Rajdhani',sans-serif; font-size:24px; font-weight:700;"><?= $total_parkir ?> transaksi</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabel Data Terbaru -->
      <div class="card fade-3">
        <div class="card-header">
          <div class="card-title">🕐 10 Transaksi Terbaru</div>
          <a href="parkir.php" class="btn btn-sm btn-outline">Lihat Semua →</a>
        </div>
        <?php if (mysqli_num_rows($recent) === 0): ?>
        <div class="empty-state">
          <div class="empty-icon">🚫</div>
          <div class="empty-title">Belum ada data parkir</div>
          <div class="empty-desc">Mulai catat kendaraan yang masuk</div>
          <a href="tambah_parkir.php" class="btn btn-primary">Catat Parkir Pertama</a>
        </div>
        <?php else: ?>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>Plat Nomor</th>
                <th>Lokasi</th>
                <th>Jenis</th>
                <th>Jam Masuk</th>
                <th>Durasi</th>
                <th>Status</th>
                <th>Tarif</th>
                <th>Foto</th>
              </tr>
            </thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($recent)): ?>
              <tr>
                <td>
                  <span style="font-family:'Rajdhani',sans-serif; font-size:15px; font-weight:700; color:var(--primary);">
                    <?= htmlspecialchars($r['plat_nomor']) ?>
                  </span>
                </td>
                <td><span class="badge badge-blue"><?= htmlspecialchars($r['nama_lokasi']) ?></span></td>
                <td><?= $r['jenis_kendaraan']==='motor'?'🛵':($r['jenis_kendaraan']==='mobil'?'🚗':'🚛') ?> <?= ucfirst($r['jenis_kendaraan']) ?></td>
                <td class="text-sm text-muted"><?= formatTanggal($r['jam_masuk']) ?></td>
                <td class="text-sm"><?= hitungDurasi($r['jam_masuk'], $r['jam_keluar']) ?></td>
                <td><?= statusBadge($r['status']) ?></td>
                <td class="text-sm">
                  <?= $r['tarif'] > 0 ? '<span style="color:var(--warn);">'.formatRupiah($r['tarif']).'</span>' : '<span class="text-muted">—</span>' ?>
                </td>
                <td>
                  <?php if ($r['foto']): ?>
                  <a href="uploads/<?= htmlspecialchars($r['foto']) ?>" target="_blank">
                    <img src="uploads/<?= htmlspecialchars($r['foto']) ?>" style="width:40px;height:40px;object-fit:cover;border-radius:6px;border:1px solid var(--border);">
                  </a>
                  <?php else: ?>
                  <span class="text-muted text-sm">—</span>
                  <?php endif; ?>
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
</body>
</html>