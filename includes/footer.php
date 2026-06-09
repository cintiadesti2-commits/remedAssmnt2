<?php // includes/footer.php ?>
<footer style="padding:18px 28px; border-top:1px solid var(--border); background:var(--bg2); margin-top:auto;">
  <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
    <span style="font-size:12px; color:var(--text-dim);">
      &copy; <?= date('Y') ?> <strong style="color:var(--primary);">SmartParking</strong> — Sistem Manajemen Parkir
    </span>
    <span style="font-size:12px; color:var(--text-dim);">PHP + MySQL 🚀</span>
  </div>
</footer>

<!-- Modal Konfirmasi Hapus -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon">🗑️</div>
    <div class="modal-title" style="color:var(--danger);">Hapus Data?</div>
    <p class="modal-desc" id="deleteMsg">Data ini akan dihapus permanen dan tidak bisa dikembalikan.</p>
    <div class="modal-actions">
      <button onclick="closeModal()" class="btn btn-outline">Batal</button>
      <a href="#" id="deleteUrl" class="btn btn-danger">Ya, Hapus</a>
    </div>
  </div>
</div>

<script>
// Sidebar mobile toggle
document.getElementById('menuBtn')?.addEventListener('click', () => {
  document.getElementById('sidebar')?.classList.toggle('open');
});

// Delete modal
function hapus(url, msg) {
  document.getElementById('deleteMsg').textContent = msg || 'Data ini akan dihapus permanen!';
  document.getElementById('deleteUrl').href = url;
  document.getElementById('deleteModal').classList.add('show');
}
function closeModal() {
  document.getElementById('deleteModal')?.classList.remove('show');
}

// Auto-hide alert
document.querySelectorAll('[data-hide]').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity 0.5s';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 500);
  }, 4000);
});

// Upload preview
document.querySelectorAll('.upload-zone').forEach(zone => {
  const inp = zone.querySelector('input[type=file]');
  const preview = zone.querySelector('.file-preview');
  if (!inp) return;
  zone.addEventListener('click', () => inp.click());
  inp.addEventListener('change', function() {
    if (this.files[0] && preview) {
      preview.style.display = 'flex';
      preview.querySelector('.fn').textContent = this.files[0].name;
    }
  });
  ['dragover','dragenter'].forEach(e => zone.addEventListener(e, ev => {
    ev.preventDefault(); zone.classList.add('drag-over');
  }));
  ['dragleave','drop'].forEach(e => zone.addEventListener(e, () => zone.classList.remove('drag-over')));
  zone.addEventListener('drop', ev => {
    ev.preventDefault();
    if (ev.dataTransfer.files[0]) {
      inp.files = ev.dataTransfer.files;
      if (preview) { preview.style.display='flex'; preview.querySelector('.fn').textContent = ev.dataTransfer.files[0].name; }
    }
  });
});
</script>