<?php
// ============================================
// koneksi.php — Koneksi Database + Helper
// ============================================

// [SOAL 1 - Variabel & Tipe Data]
$host = "localhost";      // string
$user = "root";           // string
$pass = "";               // string (kosong = default XAMPP)
$db   = "smartparking";   // string - nama database

// [SOAL 2 - Database MySQL] Koneksi ke MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// ============================================
// [SOAL 1 - Function PHP] Helper Functions
// ============================================

// Sanitasi input — mencegah XSS
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Cek apakah user sudah login
function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: login.php");
        exit;
    }
}

// Cek role user
function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header("Location: dashboard.php?error=Akses+ditolak");
        exit;
    }
}

// Format rupiah
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Format tanggal Indonesia
function formatTanggal($dt) {
    if (!$dt) return '-';
    $bln = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
    $d = date('d', strtotime($dt));
    $m = (int)date('m', strtotime($dt));
    $y = date('Y', strtotime($dt));
    $t = date('H:i', strtotime($dt));
    return "$d {$bln[$m]} $y, $t";
}

// Hitung durasi parkir (jam & menit)
function hitungDurasi($masuk, $keluar = null) {
    $selesai = $keluar ? strtotime($keluar) : time();
    $detik = $selesai - strtotime($masuk);
    $jam   = floor($detik / 3600);
    $menit = floor(($detik % 3600) / 60);
    return "{$jam}j {$menit}m";
}

// [SOAL 1 - Logika PHP] Hitung tarif otomatis
function hitungTarif($jenis, $jam_masuk, $jam_keluar = null) {
    $selesai = $jam_keluar ? strtotime($jam_keluar) : time();
    $jam = ceil(($selesai - strtotime($jam_masuk)) / 3600);

    // Percabangan (if-else) berdasarkan jenis kendaraan
    if ($jenis === 'motor') {
        $tarif_per_jam = 2000;
    } elseif ($jenis === 'mobil') {
        $tarif_per_jam = 5000;
    } else { // truk
        $tarif_per_jam = 10000;
    }

    return $jam * $tarif_per_jam;
}

// Status badge HTML
function statusBadge($status) {
    if ($status === 'parkir') {
        return '<span class="badge badge-green">🟢 Parkir</span>';
    } else {
        return '<span class="badge badge-gray">⚫ Keluar</span>';
    }
}

// Generate nama file unik untuk upload
function generateFilename($original) {
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    return time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
}