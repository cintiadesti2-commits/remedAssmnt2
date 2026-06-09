<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $email    = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirm_password'] ?? '';
    $role     = in_array($_POST['role'] ?? '', ['admin','operator','user']) ? $_POST['role'] : 'user';

    if (empty($username)) $errors[] = 'Nama lengkap wajib diisi.';
    if (empty($email)) $errors[] = 'Email wajib diisi.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Password minimal 8 karakter.';
    elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password))
        $errors[] = 'Password harus mengandung huruf dan angka.';
    if ($password !== $konfirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Email sudah terdaftar. Gunakan email lain.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt2 = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("ssss", $username, $email, $hashed, $role);

            if ($stmt2->execute()) {
                $success = 'Akun berhasil dibuat! Silakan login.';
            } else {
                $errors[] = 'Gagal membuat akun: ' . $conn->error;
            }

            $stmt2->close();
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar — EduPortal</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-wrap">
  <div class="auth-left fade-in">
    <div class="auth-brand">
      <div class="auth-brand-icon">🎓</div>
      <div class="auth-brand-name">EduPortal</div>
    </div>
    <div class="auth-tagline">
      Bergabung &<br>
      Mulai <span>Belajar</span><br>
      Hari Ini
    </div>
    <p class="auth-desc">
      Buat akun Anda dalam hitungan detik dan akses semua fitur platform manajemen kelas digital kami.
    </p>
    <div class="auth-features">
      <div class="auth-feat"><div class="auth-feat-dot"></div> Gratis untuk semua civitas akademika</div>
      <div class="auth-feat"><div class="auth-feat-dot"></div> Dua peran: Dosen & Mahasiswa</div>
      <div class="auth-feat"><div class="auth-feat-dot"></div> Akses seumur hidup ke materi</div>
    </div>
  </div>

  <div class="auth-right" style="overflow-y:auto; max-height:100vh;">
    <div class="auth-form-wrap fade-in-2">
      <div class="auth-form-title">Buat Akun Baru</div>
      <p class="auth-form-sub">Isi data berikut untuk mendaftar</p>

      <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <div>
          <strong>⚠️ Terdapat kesalahan:</strong>
          <ul style="margin: 8px 0 0 16px;">
            <?php foreach ($errors as $e): ?>
            <li style="font-size:13px; margin-top:4px;"><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($success): ?>
      <div class="alert alert-success" data-auto-close>
        ✅ <?= htmlspecialchars($success) ?>
        <a href="login.php" style="margin-left:8px; font-weight:600;">Login sekarang →</a>
      </div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <div class="input-icon-wrap">
            <span class="input-icon">👤</span>
            <input type="text" name="nama" class="form-control <?= in_array('Nama lengkap wajib diisi.', $errors) ? 'is-invalid' : '' ?>"
              placeholder="Nama lengkap sesuai KTP"
              value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Alamat Email</label>
          <div class="input-icon-wrap">
            <span class="input-icon">✉️</span>
            <input type="email" name="email" class="form-control"
              placeholder="email@kampus.ac.id"
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
        </div>

        <div class="grid-2" style="gap:16px;">
          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control"
              placeholder="Min. 8 karakter" required id="pw1">
            <div class="text-xs text-muted mt-1">Huruf + angka</div>
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi</label>
            <input type="password" name="konfirm_password" class="form-control"
              placeholder="Ulangi password" required id="pw2">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Daftar Sebagai</label>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:4px;">
            <label style="cursor:pointer;">
              <input type="radio" name="role" value="mahasiswa" style="display:none;" id="roleMhs"
                <?= ($_POST['role'] ?? '') === 'mahasiswa' || empty($_POST) ? 'checked' : '' ?>>
              <div class="role-card" id="cardMhs" style="border:2px solid; border-color: var(--accent); border-radius:10px; padding:16px; text-align:center; transition:all 0.2s;">
                <div style="font-size:28px; margin-bottom:6px;">🎒</div>
                <div style="font-size:14px; font-weight:600;">Mahasiswa</div>
                <div style="font-size:11px; color:var(--text-muted);">Mengerjakan tugas</div>
              </div>
            </label>
            <label style="cursor:pointer;">
              <input type="radio" name="role" value="dosen" style="display:none;" id="roleDosen"
                <?= ($_POST['role'] ?? '') === 'dosen' ? 'checked' : '' ?>>
              <div class="role-card" id="cardDosen" style="border:2px solid; border-color:var(--border); border-radius:10px; padding:16px; text-align:center; transition:all 0.2s;">
                <div style="font-size:28px; margin-bottom:6px;">👨‍🏫</div>
                <div style="font-size:14px; font-weight:600;">Dosen</div>
                <div style="font-size:11px; color:var(--text-muted);">Membuat tugas</div>
              </div>
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:8px;">
          Buat Akun Sekarang
        </button>
      </form>

      <p style="text-align:center; margin-top:20px; font-size:14px; color:var(--text-muted);">
        Sudah punya akun?
        <a href="login.php" style="color:var(--accent); font-weight:500;">Login di sini →</a>
      </p>
    </div>
  </div>
</div>

<script>
function updateRoleCards() {
  const mhs = document.getElementById('roleMhs').checked;
  document.getElementById('cardMhs').style.borderColor = mhs ? 'var(--accent)' : 'var(--border)';
  document.getElementById('cardDosen').style.borderColor = mhs ? 'var(--border)' : 'var(--accent)';
}
document.getElementById('roleMhs').addEventListener('change', updateRoleCards);
document.getElementById('roleDosen').addEventListener('change', updateRoleCards);
updateRoleCards();

// Password match indicator
document.getElementById('pw2').addEventListener('input', function() {
  const match = this.value === document.getElementById('pw1').value;
  this.classList.toggle('is-valid', match && this.value.length > 0);
  this.classList.toggle('is-invalid', !match && this.value.length > 0);
});
</script>
</body>
</html>