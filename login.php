<?php
// [SOAL 5 - Session & Authentication] Login
session_start();
include 'koneksi.php';

if (isset($_SESSION['login'])) { header("Location: dashboard.php"); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // [SOAL 6 - Validasi Form]
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username)) $errors[] = 'Username wajib diisi.';
    if (empty($password)) $errors[] = 'Password wajib diisi.';

    if (empty($errors)) {
        // [SOAL 2 - Database MySQL] Query SELECT
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row && password_verify($password, $row['password'])) {
            // [SOAL 5 - Session]
            $_SESSION['login'] = true;
            $_SESSION['user']  = $row['username'];
            $_SESSION['uid']   = $row['id'];
            $_SESSION['role']  = $row['role'];
            header("Location: dashboard.php");
            exit;
        } else {
            $errors[] = 'Username atau password salah.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login — SmartParking</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <!-- LEFT PANEL -->
  <div class="auth-left fade-0">
    <div class="auth-logo">
      <div class="auth-logo-icon">🚗</div>
      <div class="auth-logo-text">SMARTPARKING</div>
    </div>
    <div class="auth-headline">
      Sistem Parkir<br><span class="hl">Cerdas</span><br>& Efisien
    </div>
    <p class="auth-desc">
      Monitor, catat, dan kelola data kendaraan parkir secara real-time dengan antarmuka modern dan intuitif.
    </p>
    <div class="auth-stats">
      <div>
        <div class="auth-stat-num">99%</div>
        <div class="auth-stat-lbl">Akurasi Data</div>
      </div>
      <div>
        <div class="auth-stat-num">24/7</div>
        <div class="auth-stat-lbl">Monitoring</div>
      </div>
      <div>
        <div class="auth-stat-num">Real-time</div>
        <div class="auth-stat-lbl">Update</div>
      </div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="auth-right">
    <div class="auth-card fade-1">
      <div class="auth-card-title">Masuk Sistem</div>
      <p class="auth-card-sub">Gunakan akun operator Anda</p>

      <!-- Demo Box -->
      <div class="demo-box">
        <div class="demo-box-title">🔑 Akun Demo</div>
        <div class="demo-row"><span>Admin</span><span class="demo-val">admin / admin123</span></div>
        <div class="demo-row"><span>Operator</span><span class="demo-val">operator1 / admin123</span></div>
        <div class="demo-row"><span>User</span><span class="demo-val">user1 / admin123</span></div>
      </div>

      <?php if (!empty($errors)): ?>
      <div class="alert alert-danger" data-hide>
        <span>⚠️</span>
        <div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
      </div>
      <?php endif; ?>

      <form method="POST" id="loginForm">
        <div class="form-group">
          <label class="form-label">Username</label>
          <div class="input-wrap">
            <span class="input-icon">👤</span>
            <input type="text" name="username" class="form-control <?= !empty($errors)?'is-invalid':'' ?>"
              placeholder="Masukkan username"
              value="<?= htmlspecialchars($_POST['username']??'') ?>" required autofocus>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" name="password" id="pwInput" class="form-control"
              placeholder="Masukkan password" required>
            <button type="button" onclick="togglePw()"
              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:var(--text-muted);">👁</button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:6px;" id="submitBtn">
          <span id="btnTxt">🚀 Masuk Sekarang</span>
        </button>
      </form>

      <p style="text-align:center; margin-top:20px; font-size:13px; color:var(--text-muted);">
        Belum punya akun?
        <a href="register.php" style="color:var(--primary); font-weight:600;">Daftar di sini →</a>
      </p>
    </div>
  </div>
</div>

<script>
function togglePw() {
  const p = document.getElementById('pwInput');
  p.type = p.type === 'password' ? 'text' : 'password';
}
document.getElementById('loginForm').addEventListener('submit', function() {
  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  document.getElementById('btnTxt').textContent = '⏳ Memproses...';
});
</script>
</body>
</html>