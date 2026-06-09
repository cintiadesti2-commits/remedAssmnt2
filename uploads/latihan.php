<?php
// ============================================
// latihan_php.php
// [SOAL 1 - Dasar Pemrograman Web PHP]
// ============================================
session_start();
include 'koneksi.php';
requireLogin();

// =============================================
// 1. SINTAKS PHP & OUTPUT
// =============================================
$output_1 = "Selamat datang di SmartParking System!";

// =============================================
// 2. VARIABEL & TIPE DATA
// =============================================
$nama_kendaraan  = "Toyota Avanza";   // string
$plat_nomor      = "D 1234 AB";       // string
$tahun_produksi  = 2020;              // integer
$kapasitas_mesin = 1.5;               // float
$is_parkir       = true;              // boolean
$jam_masuk       = null;              // null

// =============================================
// 3. OPERATOR PHP
// =============================================
$tarif_motor = 2000;
$tarif_mobil = 5000;
$tarif_truk  = 10000;

$total_tarif      = $tarif_motor + $tarif_mobil + $tarif_truk;   // aritmatika
$rata_tarif       = $total_tarif / 3;
$sisa_parkir      = 50 - 12;                                      // sisa slot
$persen_terisi    = round((12 / 50) * 100, 1);                    // persentase
$gabung           = "Kendaraan: " . $plat_nomor;                  // concatenation
$tarif_double     = $tarif_mobil * 2;                             // perkalian
$is_sama          = ($tarif_motor == 2000);                       // comparison

// =============================================
// 4. PERCABANGAN (if-else)
// =============================================
$jumlah_kendaraan = 35; // contoh input
if ($jumlah_kendaraan <= 10) {
    $status_kepadatan = "🟢 Sepi";
    $warna_status     = "out-ok";
} elseif ($jumlah_kendaraan <= 30) {
    $status_kepadatan = "🟡 Normal";
    $warna_status     = "out-grade";
} elseif ($jumlah_kendaraan <= 50) {
    $status_kepadatan = "🟠 Ramai";
    $warna_status     = "out-grade";
} else {
    $status_kepadatan = "🔴 Penuh";
    $warna_status     = "out-bool";
}

// Switch-case untuk jenis kendaraan
$jenis = "mobil";
switch ($jenis) {
    case "motor": $ikon_kendaraan = "🛵"; break;
    case "mobil": $ikon_kendaraan = "🚗"; break;
    case "truk":  $ikon_kendaraan = "🚛"; break;
    default:      $ikon_kendaraan = "❓";
}

// =============================================
// 5. PERULANGAN
// =============================================
$daftar_lokasi = [
    "Parkir Gedung A",
    "Parkir Gedung B",
    "Parkir Outdoor",
    "Parkir VIP",
    "Parkir Motor"
];

$jenis_kendaraan_list = ["motor" => 2000, "mobil" => 5000, "truk" => 10000];

// For loop: hitung slot 1-5
$slot_list = [];
for ($i = 1; $i <= 5; $i++) {
    $slot_list[] = "Slot P-" . str_pad($i, 2, '0', STR_PAD_LEFT);
}

// =============================================
// 6. FUNCTION PHP
// =============================================
function hitungTarifLengkap($jenis, $durasi_jam) {
    // Array tarif
    $tarif = ["motor" => 2000, "mobil" => 5000, "truk" => 10000];
    $harga = $tarif[$jenis] ?? 0;
    return $harga * $durasi_jam;
}

function cekStatusParkir($slot_terisi, $kapasitas) {
    $persen = ($slot_terisi / $kapasitas) * 100;
    if ($persen >= 90)  return ["Penuh", "out-bool"];
    if ($persen >= 70)  return ["Ramai", "out-grade"];
    if ($persen >= 40)  return ["Normal", "out-grade"];
    return ["Sepi", "out-ok"];
}

function formatPlatNomor($plat) {
    return strtoupper(trim($plat));
}

// Panggil function
$bayar_motor = hitungTarifLengkap("motor", 3);
$bayar_mobil = hitungTarifLengkap("mobil", 2);
$bayar_truk  = hitungTarifLengkap("truk",  1);

[$stat, $cls] = cekStatusParkir(38, 50);
$plat_formatted = formatPlatNomor("  d 5678 cd  ");

// =============================================
// 7. STRING FUNCTIONS
// =============================================
$str_upper  = strtoupper("smartparking");
$str_len    = strlen("Toyota Avanza");
$str_sub    = substr("D 1234 AB", 0, 1);  // Huruf depan plat
$str_rep    = str_replace("D", "B", "D 1234 AB");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dasar PHP — SmartParking</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-wrap">
  <?php include 'includes/navbar.php'; ?>
  <div class="main">
    <div class="topbar">
      <div class="topbar-left">
        <div class="page-title">Dasar Pemrograman PHP</div>
        <div class="page-sub">Soal 1 — Sintaks, Variabel, Operator, Percabangan, Perulangan, Function</div>
      </div>
    </div>

    <div class="page-body">
      <div style="display:flex; flex-direction:column; gap:20px;">

        <!-- 1. SINTAKS & OUTPUT -->
        <div class="card fade-0">
          <div class="card-header">
            <div class="card-title">1️⃣ Sintaks PHP & Output</div>
            <span class="badge badge-green">echo / print</span>
          </div>
          <div class="card-body">
            <div class="php-output">
              <div class="out-section">Output</div>
              <span class="out-key">echo</span> → <span class="out-str">"<?= $output_1 ?>"</span>
            </div>
          </div>
        </div>

        <!-- 2. VARIABEL & TIPE DATA -->
        <div class="card fade-1">
          <div class="card-header">
            <div class="card-title">2️⃣ Variabel & Tipe Data</div>
            <span class="badge badge-blue">string, int, float, bool, null</span>
          </div>
          <div class="card-body">
            <div class="php-output">
              <div class="out-section">Variabel yang Didefinisikan</div>
              <div><span class="out-key">$nama_kendaraan</span>  = <span class="out-str">"<?= $nama_kendaraan ?>"</span> <span class="text-muted">(string)</span></div>
              <div><span class="out-key">$plat_nomor</span>      = <span class="out-str">"<?= $plat_nomor ?>"</span> <span class="text-muted">(string)</span></div>
              <div><span class="out-key">$tahun_produksi</span>  = <span class="out-val"><?= $tahun_produksi ?></span> <span class="text-muted">(integer)</span></div>
              <div><span class="out-key">$kapasitas_mesin</span> = <span class="out-val"><?= $kapasitas_mesin ?></span> <span class="text-muted">(float)</span></div>
              <div><span class="out-key">$is_parkir</span>       = <span class="out-bool"><?= $is_parkir ? 'true' : 'false' ?></span> <span class="text-muted">(boolean)</span></div>
              <div><span class="out-key">$jam_masuk</span>       = <span class="out-bool">null</span> <span class="text-muted">(null)</span></div>
            </div>
          </div>
        </div>

        <!-- 3. OPERATOR -->
        <div class="card fade-2">
          <div class="card-header">
            <div class="card-title">3️⃣ Operator PHP</div>
            <span class="badge badge-yellow">+, -, *, /, %, .</span>
          </div>
          <div class="card-body">
            <div class="php-output">
              <div class="out-section">Aritmatika</div>
              <div><span class="out-key">$total_tarif</span>   = <?= $tarif_motor ?> + <?= $tarif_mobil ?> + <?= $tarif_truk ?> = <span class="out-val"><?= $total_tarif ?></span></div>
              <div><span class="out-key">$rata_tarif</span>    = total / 3 = <span class="out-val"><?= $rata_tarif ?></span></div>
              <div><span class="out-key">$sisa_parkir</span>   = 50 - 12 = <span class="out-val"><?= $sisa_parkir ?> slot</span></div>
              <div><span class="out-key">$persen_terisi</span> = (12/50)*100 = <span class="out-val"><?= $persen_terisi ?>%</span></div>
              <div class="out-section">String & Comparison</div>
              <div><span class="out-key">$gabung</span>   = <span class="out-str">"<?= $gabung ?>"</span></div>
              <div><span class="out-key">$is_sama</span>  = <span class="out-bool"><?= $is_sama ? 'true' : 'false' ?></span></div>
            </div>
          </div>
        </div>

        <!-- 4. PERCABANGAN -->
        <div class="card fade-3">
          <div class="card-header">
            <div class="card-title">4️⃣ Percabangan (if-else & switch)</div>
            <span class="badge badge-blue">if / elseif / else / switch</span>
          </div>
          <div class="card-body">
            <div class="php-output">
              <div class="out-section">if-elseif-else: Status Kepadatan Parkir</div>
              <div><span class="out-key">$jumlah_kendaraan</span> = <span class="out-val"><?= $jumlah_kendaraan ?></span></div>
              <div>→ Status: <span class="<?= $warna_status ?> fw-bold"><?= $status_kepadatan ?></span></div>
              <div class="out-section">switch-case: Ikon Kendaraan</div>
              <div><span class="out-key">$jenis</span> = <span class="out-str">"<?= $jenis ?>"</span></div>
              <div>→ Ikon: <span class="out-val"><?= $ikon_kendaraan ?> <?= $jenis ?></span></div>
            </div>
          </div>
        </div>

        <!-- 5. PERULANGAN -->
        <div class="card fade-0">
          <div class="card-header">
            <div class="card-title">5️⃣ Perulangan</div>
            <span class="badge badge-green">foreach / for / while</span>
          </div>
          <div class="card-body">
            <div class="php-output">
              <div class="out-section">foreach: Daftar Lokasi Parkir</div>
              <?php foreach ($daftar_lokasi as $i => $lok): ?>
              <div>  [<?= $i ?>] → <span class="out-str">"<?= $lok ?>"</span></div>
              <?php endforeach; ?>

              <div class="out-section">foreach associative: Tarif per Jenis</div>
              <?php foreach ($jenis_kendaraan_list as $k => $v): ?>
              <div>  <span class="out-key"><?= $k ?></span> → <span class="out-val"><?= formatRupiah($v) ?>/jam</span></div>
              <?php endforeach; ?>

              <div class="out-section">for: Nomor Slot Parkir</div>
              <div><?= implode(' | ', array_map(fn($s) => "<span class='out-val'>$s</span>", $slot_list)) ?></div>
            </div>
          </div>
        </div>

        <!-- 6. FUNCTION -->
        <div class="card fade-1">
          <div class="card-header">
            <div class="card-title">6️⃣ Function PHP</div>
            <span class="badge badge-yellow">function, parameter, return</span>
          </div>
          <div class="card-body">
            <div class="php-output">
              <div class="out-section">hitungTarifLengkap($jenis, $durasi_jam)</div>
              <div>  motor × 3 jam  = <span class="out-val"><?= formatRupiah($bayar_motor) ?></span></div>
              <div>  mobil × 2 jam  = <span class="out-val"><?= formatRupiah($bayar_mobil) ?></span></div>
              <div>  truk  × 1 jam  = <span class="out-val"><?= formatRupiah($bayar_truk) ?></span></div>
              <div class="out-section">cekStatusParkir($slot_terisi=38, $kapasitas=50)</div>
              <div>  → <span class="<?= $cls ?> fw-bold"><?= $stat ?></span> (<?= round(38/50*100) ?>% terisi)</div>
              <div class="out-section">formatPlatNomor("  d 5678 cd  ")</div>
              <div>  → <span class="out-str">"<?= $plat_formatted ?>"</span></div>
              <div class="out-section">String Functions</div>
              <div>  strtoupper("smartparking") → <span class="out-val">"<?= $str_upper ?>"</span></div>
              <div>  strlen("Toyota Avanza")   → <span class="out-val"><?= $str_len ?></span></div>
              <div>  substr("D 1234 AB", 0, 1) → <span class="out-val">"<?= $str_sub ?>"</span></div>
              <div>  str_replace("D","B",...) → <span class="out-val">"<?= $str_rep ?>"</span></div>
            </div>
          </div>
        </div>

      </div>
    </div>
    <?php include 'includes/footer.php'; ?>
  </div>
</div>
</body></html>