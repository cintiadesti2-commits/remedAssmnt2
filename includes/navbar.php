/* ============================================
   SmartParking — Dark Industrial UI
   Font: Rajdhani (display) + Nunito (body)
   Theme: Dark navy + electric green accents
   ============================================ */

@import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Nunito:wght@300;400;500;600;700&display=swap');

:root {
  --bg:        #0d1117;
  --bg2:       #161b22;
  --bg3:       #1c2333;
  --surface:   #21262d;
  --surface2:  #30363d;
  --border:    #30363d;
  --border2:   #444c56;
  --primary:   #00e676;
  --primary-d: #00c853;
  --primary-bg:rgba(0,230,118,0.08);
  --accent:    #00b4d8;
  --accent-bg: rgba(0,180,216,0.08);
  --warn:      #ffd60a;
  --warn-bg:   rgba(255,214,10,0.1);
  --danger:    #ff4444;
  --danger-bg: rgba(255,68,68,0.1);
  --text:      #e6edf3;
  --text-muted:#8b949e;
  --text-dim:  #484f58;
  --sidebar-w: 240px;
  --radius:    10px;
  --radius-sm: 6px;
  --transition:all 0.2s cubic-bezier(0.4,0,0.2,1);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'Nunito', sans-serif;
  background: var(--bg);
  color: var(--text);
  font-size: 14px;
  line-height: 1.6;
}

h1,h2,h3,h4,h5 {
  font-family: 'Rajdhani', sans-serif;
  font-weight: 600;
  letter-spacing: 0.3px;
}

a { text-decoration: none; color: inherit; transition: var(--transition); }

/* ============================================
   AUTH PAGES
   ============================================ */
.auth-page {
  min-height: 100vh;
  display: flex;
  background: var(--bg);
  position: relative;
  overflow: hidden;
}

/* Grid pattern background */
.auth-page::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,230,118,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,230,118,0.03) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
}

.auth-page::after {
  content: '';
  position: absolute;
  width: 500px; height: 500px;
  background: radial-gradient(circle, rgba(0,230,118,0.06) 0%, transparent 65%);
  top: -100px; right: -100px;
  pointer-events: none;
}

.auth-left {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 60px;
  position: relative;
  z-index: 1;
}

.auth-logo {
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 56px;
}

.auth-logo-icon {
  width: 52px; height: 52px;
  background: var(--primary);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 26px;
  box-shadow: 0 0 24px rgba(0,230,118,0.35);
}

.auth-logo-text {
  font-family: 'Rajdhani', sans-serif;
  font-size: 28px;
  font-weight: 700;
  color: #fff;
  letter-spacing: 1px;
}

.auth-headline {
  font-family: 'Rajdhani', sans-serif;
  font-size: 48px;
  font-weight: 700;
  line-height: 1.1;
  color: #fff;
  margin-bottom: 18px;
}

.auth-headline .hl { color: var(--primary); }

.auth-desc {
  color: var(--text-muted);
  font-size: 15px;
  max-width: 360px;
  line-height: 1.75;
  margin-bottom: 40px;
}

.auth-stats {
  display: flex;
  gap: 32px;
}

.auth-stat-num {
  font-family: 'Rajdhani', sans-serif;
  font-size: 28px;
  font-weight: 700;
  color: var(--primary);
}

.auth-stat-lbl {
  font-size: 12px;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.8px;
}

.auth-right {
  width: 440px;
  background: var(--bg2);
  border-left: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 50px 44px;
  position: relative;
  z-index: 1;
  overflow-y: auto;
}

.auth-card { width: 100%; }

.auth-card-title {
  font-family: 'Rajdhani', sans-serif;
  font-size: 28px;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 4px;
}

.auth-card-sub {
  font-size: 14px;
  color: var(--text-muted);
  margin-bottom: 32px;
}

/* Demo box */
.demo-box {
  background: var(--bg3);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 14px 16px;
  margin-bottom: 24px;
  font-size: 13px;
}

.demo-box-title {
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  color: var(--primary);
  margin-bottom: 8px;
}

.demo-row {
  display: flex;
  justify-content: space-between;
  color: var(--text-muted);
  padding: 2px 0;
}

.demo-val { color: var(--text); font-family: 'Rajdhani', sans-serif; }

/* ============================================
   FORM ELEMENTS
   ============================================ */
.form-group { margin-bottom: 18px; }

.form-label {
  display: block;
  font-size: 11px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.7px;
  color: var(--text-muted);
  margin-bottom: 7px;
}

.form-control {
  width: 100%;
  padding: 11px 14px;
  background: var(--bg3);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  color: var(--text);
  font-family: 'Nunito', sans-serif;
  font-size: 14px;
  transition: var(--transition);
  outline: none;
}

.form-control:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(0,230,118,0.12);
  background: var(--surface);
}

.form-control.is-invalid {
  border-color: var(--danger);
  box-shadow: 0 0 0 3px var(--danger-bg);
}

select.form-control {
  cursor: pointer;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%238b949e' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 36px;
}

textarea.form-control { resize: vertical; min-height: 90px; }

.input-wrap { position: relative; }
.input-wrap .form-control { padding-left: 40px; }
.input-icon {
  position: absolute;
  left: 13px; top: 50%;
  transform: translateY(-50%);
  font-size: 16px;
  color: var(--text-dim);
  pointer-events: none;
}

.invalid-msg {
  font-size: 12px;
  color: var(--danger);
  margin-top: 5px;
}

/* ============================================
   BUTTONS
   ============================================ */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 10px 20px;
  border-radius: var(--radius-sm);
  font-family: 'Nunito', sans-serif;
  font-size: 14px;
  font-weight: 600;
  border: 1px solid transparent;
  cursor: pointer;
  transition: var(--transition);
  white-space: nowrap;
}

.btn:active { transform: scale(0.97); }

.btn-primary {
  background: var(--primary);
  color: #0d1117;
  border-color: var(--primary);
  box-shadow: 0 0 16px rgba(0,230,118,0.2);
}
.btn-primary:hover {
  background: #00ff88;
  box-shadow: 0 0 24px rgba(0,230,118,0.4);
}

.btn-accent {
  background: var(--accent);
  color: #0d1117;
}
.btn-accent:hover { background: #00d6ff; }

.btn-danger {
  background: var(--danger-bg);
  color: var(--danger);
  border-color: rgba(255,68,68,0.3);
}
.btn-danger:hover { background: var(--danger); color: #fff; }

.btn-outline {
  background: transparent;
  border-color: var(--border2);
  color: var(--text-muted);
}
.btn-outline:hover { border-color: var(--primary); color: var(--primary); }

.btn-warn {
  background: var(--warn-bg);
  color: var(--warn);
  border-color: rgba(255,214,10,0.3);
}
.btn-warn:hover { background: var(--warn); color: #0d1117; }

.btn-sm { padding: 6px 13px; font-size: 13px; }
.btn-lg { padding: 13px 26px; font-size: 15px; }
.btn-full { width: 100%; justify-content: center; }
.btn-icon { padding: 8px; border-radius: var(--radius-sm); }

/* ============================================
   SIDEBAR LAYOUT
   ============================================ */
.app-wrap { display: flex; min-height: 100vh; }

.sidebar {
  width: var(--sidebar-w);
  background: var(--bg2);
  border-right: 1px solid var(--border);
  position: fixed;
  left: 0; top: 0; bottom: 0;
  display: flex;
  flex-direction: column;
  z-index: 100;
  overflow-y: auto;
}

.sb-brand {
  padding: 22px 20px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 12px;
}

.sb-brand-icon {
  width: 40px; height: 40px;
  background: var(--primary);
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  box-shadow: 0 0 14px rgba(0,230,118,0.3);
  flex-shrink: 0;
}

.sb-app-name {
  font-family: 'Rajdhani', sans-serif;
  font-size: 18px;
  font-weight: 700;
  color: #fff;
  letter-spacing: 0.5px;
}

.sb-version {
  font-size: 10px;
  color: var(--text-dim);
  letter-spacing: 0.5px;
}

.sb-user {
  padding: 16px 20px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 11px;
}

.sb-avatar {
  width: 36px; height: 36px;
  border-radius: 8px;
  background: var(--surface);
  border: 1px solid var(--border2);
  display: flex; align-items: center; justify-content: center;
  font-family: 'Rajdhani', sans-serif;
  font-weight: 700;
  font-size: 14px;
  color: var(--primary);
  flex-shrink: 0;
}

.sb-username {
  font-size: 14px;
  font-weight: 600;
  color: var(--text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.sb-role {
  font-size: 11px;
  color: var(--text-muted);
  text-transform: capitalize;
}

.sb-nav { flex: 1; padding: 14px 12px; }

.sb-section {
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--text-dim);
  padding: 12px 8px 7px;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 10px;
  border-radius: var(--radius-sm);
  color: var(--text-muted);
  font-size: 14px;
  font-weight: 500;
  margin-bottom: 2px;
  transition: var(--transition);
}

.nav-link:hover {
  background: var(--surface);
  color: var(--text);
}

.nav-link.active {
  background: var(--primary-bg);
  color: var(--primary);
  border: 1px solid rgba(0,230,118,0.15);
}

.nav-link .ni { font-size: 17px; flex-shrink: 0; }

.nav-link .nbadge {
  margin-left: auto;
  background: var(--primary-bg);
  color: var(--primary);
  font-size: 11px;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: 20px;
}

.sb-footer {
  padding: 12px;
  border-top: 1px solid var(--border);
}

/* ============================================
   MAIN CONTENT
   ============================================ */
.main { flex: 1; margin-left: var(--sidebar-w); display: flex; flex-direction: column; }

.topbar {
  background: var(--bg2);
  border-bottom: 1px solid var(--border);
  padding: 16px 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 50;
}

.topbar-left .page-title {
  font-family: 'Rajdhani', sans-serif;
  font-size: 22px;
  font-weight: 700;
  color: var(--text);
}

.topbar-left .page-sub { font-size: 13px; color: var(--text-muted); margin-top: 1px; }

.topbar-right { display: flex; align-items: center; gap: 10px; }

.page-body { flex: 1; padding: 28px; }

/* Live dot */
.live-dot {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-size: 12px;
  color: var(--primary);
  font-weight: 600;
  padding: 6px 14px;
  background: var(--primary-bg);
  border: 1px solid rgba(0,230,118,0.2);
  border-radius: 20px;
}

.live-dot::before {
  content: '';
  width: 7px; height: 7px;
  border-radius: 50%;
  background: var(--primary);
  box-shadow: 0 0 6px var(--primary);
  animation: pulse 1.5s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.4; }
}

/* ============================================
   STAT CARDS
   ============================================ */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
  gap: 16px;
  margin-bottom: 28px;
}

.stat-card {
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 22px;
  position: relative;
  overflow: hidden;
  transition: var(--transition);
}

.stat-card:hover {
  border-color: var(--border2);
  transform: translateY(-2px);
}

.stat-card::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 2px;
}

.stat-card.green::after  { background: var(--primary); }
.stat-card.blue::after   { background: var(--accent); }
.stat-card.yellow::after { background: var(--warn); }
.stat-card.red::after    { background: var(--danger); }

.stat-icon {
  width: 44px; height: 44px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  margin-bottom: 14px;
}

.stat-card.green .stat-icon  { background: var(--primary-bg); }
.stat-card.blue .stat-icon   { background: var(--accent-bg); }
.stat-card.yellow .stat-icon { background: var(--warn-bg); }
.stat-card.red .stat-icon    { background: var(--danger-bg); }

.stat-num {
  font-family: 'Rajdhani', sans-serif;
  font-size: 34px;
  font-weight: 700;
  color: var(--text);
  line-height: 1;
  margin-bottom: 5px;
}

.stat-lbl {
  font-size: 12px;
  color: var(--text-muted);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* ============================================
   CARDS
   ============================================ */
.card {
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
}

.card-header {
  padding: 18px 22px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.card-title {
  font-family: 'Rajdhani', sans-serif;
  font-size: 16px;
  font-weight: 600;
  color: var(--text);
}

.card-body { padding: 22px; }

/* ============================================
   TABLE
   ============================================ */
.table-wrap { overflow-x: auto; }

.table {
  width: 100%;
  border-collapse: collapse;
}

.table th {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  color: var(--text-muted);
  padding: 11px 16px;
  text-align: left;
  border-bottom: 1px solid var(--border);
  background: var(--bg3);
  white-space: nowrap;
}

.table td {
  padding: 13px 16px;
  border-bottom: 1px solid var(--border);
  font-size: 14px;
  color: var(--text);
  vertical-align: middle;
}

.table tr:last-child td { border-bottom: none; }
.table tbody tr:hover td { background: var(--bg3); }

/* ============================================
   BADGES
   ============================================ */
.badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.badge-green  { background: var(--primary-bg); color: var(--primary); border: 1px solid rgba(0,230,118,0.2); }
.badge-blue   { background: var(--accent-bg); color: var(--accent); }
.badge-yellow { background: var(--warn-bg); color: var(--warn); }
.badge-red    { background: var(--danger-bg); color: var(--danger); }
.badge-gray   { background: var(--surface); color: var(--text-muted); }

/* ============================================
   ALERTS
   ============================================ */
.alert {
  padding: 13px 16px;
  border-radius: var(--radius-sm);
  font-size: 14px;
  display: flex;
  align-items: flex-start;
  gap: 9px;
  margin-bottom: 18px;
  border: 1px solid;
}

.alert-success { background: var(--primary-bg); border-color: rgba(0,230,118,0.25); color: #00e676; }
.alert-danger  { background: var(--danger-bg); border-color: rgba(255,68,68,0.3); color: #ff6b6b; }
.alert-warn    { background: var(--warn-bg); border-color: rgba(255,214,10,0.3); color: var(--warn); }
.alert-info    { background: var(--accent-bg); border-color: rgba(0,180,216,0.25); color: var(--accent); }

/* ============================================
   UPLOAD ZONE
   ============================================ */
.upload-zone {
  border: 2px dashed var(--border2);
  border-radius: var(--radius);
  padding: 32px;
  text-align: center;
  cursor: pointer;
  transition: var(--transition);
  background: var(--bg3);
}

.upload-zone:hover, .upload-zone.drag-over {
  border-color: var(--primary);
  background: var(--primary-bg);
}

.upload-zone input[type="file"] { display: none; }

.upload-icon { font-size: 36px; margin-bottom: 10px; opacity: 0.5; }
.upload-text { font-size: 14px; color: var(--text-muted); margin-bottom: 4px; }
.upload-hint { font-size: 12px; color: var(--text-dim); }

.file-preview {
  margin-top: 10px;
  padding: 9px 14px;
  background: var(--primary-bg);
  border: 1px solid rgba(0,230,118,0.2);
  border-radius: var(--radius-sm);
  display: flex;
  align-items: center;
  gap: 9px;
  font-size: 13px;
  color: var(--primary);
}

/* ============================================
   EMPTY STATE
   ============================================ */
.empty-state {
  text-align: center;
  padding: 56px 32px;
}

.empty-icon { font-size: 48px; opacity: 0.2; margin-bottom: 14px; }
.empty-title { font-size: 17px; font-weight: 700; color: var(--text-muted); margin-bottom: 7px; }
.empty-desc { font-size: 13px; color: var(--text-dim); margin-bottom: 20px; }

/* ============================================
   MODAL
   ============================================ */
.modal-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.7);
  z-index: 1000;
  align-items: center;
  justify-content: center;
  backdrop-filter: blur(3px);
}

.modal-overlay.show { display: flex; }

.modal-box {
  background: var(--bg2);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 32px;
  max-width: 400px;
  width: 90%;
  text-align: center;
  animation: mIn 0.2s ease;
}

@keyframes mIn {
  from { transform: scale(0.92); opacity: 0; }
  to   { transform: scale(1); opacity: 1; }
}

.modal-icon { font-size: 44px; margin-bottom: 14px; }
.modal-title { font-family: 'Rajdhani', sans-serif; font-size: 22px; font-weight: 700; margin-bottom: 8px; }
.modal-desc { font-size: 14px; color: var(--text-muted); margin-bottom: 24px; line-height: 1.6; }
.modal-actions { display: flex; gap: 10px; justify-content: center; }

/* ============================================
   CODE OUTPUT (Latihan PHP)
   ============================================ */
.php-output {
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 22px;
  font-family: 'Courier New', monospace;
  font-size: 13px;
  line-height: 2;
}

.php-output .out-section {
  font-family: 'Rajdhani', sans-serif;
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.7px;
  color: var(--text-dim);
  padding: 8px 0 4px;
  border-top: 1px solid var(--border);
  margin-top: 8px;
}

.php-output .out-section:first-child { border-top: none; margin-top: 0; padding-top: 0; }
.out-key   { color: var(--accent); }
.out-val   { color: var(--primary); }
.out-str   { color: #ffa657; }
.out-bool  { color: #ff7b72; }
.out-grade { color: var(--warn); font-weight: 700; }
.out-ok    { color: var(--primary); font-weight: 700; }

/* ============================================
   UTILITIES & ANIMATIONS
   ============================================ */
.grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
.grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
.flex { display: flex; }
.items-center { align-items: center; }
.justify-between { justify-content: space-between; }
.gap-2 { gap: 8px; }
.gap-3 { gap: 12px; }
.mb-3 { margin-bottom: 18px; }
.mb-4 { margin-bottom: 24px; }
.mt-4 { margin-top: 24px; }
.text-sm { font-size: 13px; }
.text-xs { font-size: 11px; }
.text-muted { color: var(--text-muted); }
.text-green { color: var(--primary); }
.text-red   { color: var(--danger); }
.text-yellow{ color: var(--warn); }
.fw-bold { font-weight: 700; }
.truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(14px); }
  to   { opacity: 1; transform: translateY(0); }
}

.fade-0 { animation: fadeUp 0.35s ease both; }
.fade-1 { animation: fadeUp 0.35s ease 0.08s both; }
.fade-2 { animation: fadeUp 0.35s ease 0.16s both; }
.fade-3 { animation: fadeUp 0.35s ease 0.24s both; }
.fade-4 { animation: fadeUp 0.35s ease 0.32s both; }

@media (max-width: 900px) {
  .sidebar { transform: translateX(-100%); }
  .sidebar.open { transform: translateX(0); }
  .main { margin-left: 0; }
  .auth-left { display: none; }
  .auth-right { width: 100%; }
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .grid-2,.grid-3 { grid-template-columns: 1fr; }
}