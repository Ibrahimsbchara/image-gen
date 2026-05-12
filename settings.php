<?php
require_once __DIR__ . '/db.php';
$doctorName = getSetting('doctor_name', '');
$titles     = getTitles();
$captions   = getCaptions();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Settings — Collage Creator</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
:root {
  --bg:#0a0a0a; --surface:#141414; --surface2:#1e1e1e; --border:#2c2c2c; --border2:#3a3a3a;
  --accent:#c9a96e; --accent2:#e8c98e; --text:#e2e2e2; --muted:#888; --danger:#e07070; --success:#70c090;
}
body { background:var(--bg); color:var(--text); font-family:'Inter',sans-serif; font-size:14px; min-height:100vh; }

/* Header */
.hdr { height:60px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 32px; }
.hdr h1 { font-family:'Playfair Display',serif; font-size:20px; color:var(--accent); }
.back-btn { text-decoration:none; color:var(--muted); font-size:13px; font-weight:500; border:1.5px solid var(--border2); padding:7px 16px; border-radius:8px; transition:all .15s; }
.back-btn:hover { border-color:var(--accent); color:var(--accent); }

/* Page */
.page { max-width:700px; margin:36px auto; padding:0 24px 60px; }

/* Cards */
.card { background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:24px; margin-bottom:20px; }
.card-title { font-size:13px; font-weight:600; color:var(--accent); letter-spacing:.04em; text-transform:uppercase; margin-bottom:18px; display:flex; align-items:center; gap:8px; }

/* Doctor name */
.input-row { display:flex; gap:10px; }
.input-row input { flex:1; background:var(--surface2); border:1.5px solid var(--border); border-radius:8px; color:var(--text); padding:10px 14px; font-size:14px; font-family:inherit; outline:none; transition:border-color .15s; }
.input-row input:focus { border-color:var(--accent); }
.input-row input::placeholder { color:var(--muted); }
.btn-save { background:var(--accent); color:#0a0a0a; border:none; border-radius:8px; padding:10px 20px; font-size:13px; font-weight:700; font-family:inherit; cursor:pointer; transition:background .15s; white-space:nowrap; }
.btn-save:hover { background:var(--accent2); }

/* List items */
.list { display:flex; flex-direction:column; gap:8px; margin-bottom:14px; }
.list-item {
  display:flex; align-items:center; justify-content:space-between;
  background:var(--surface2); border:1px solid var(--border); border-radius:8px;
  padding:10px 14px; font-size:13px; gap:10px;
}
.list-item span { flex:1; color:var(--text); }
.list-item .btn-del {
  background:transparent; border:1px solid var(--border2); color:var(--muted);
  border-radius:6px; padding:4px 10px; font-size:12px; cursor:pointer;
  transition:all .15s; font-family:inherit;
}
.list-item .btn-del:hover { border-color:var(--danger); color:var(--danger); }
.list-empty { color:var(--muted); font-size:13px; font-style:italic; padding:8px 0; }

/* Add row */
.add-row { display:flex; gap:8px; }
.add-row input { flex:1; background:var(--surface2); border:1.5px solid var(--border); border-radius:8px; color:var(--text); padding:9px 13px; font-size:13px; font-family:inherit; outline:none; transition:border-color .15s; }
.add-row input:focus { border-color:var(--accent); }
.add-row input::placeholder { color:var(--muted); }
.btn-add { background:transparent; border:1.5px solid var(--accent); color:var(--accent); border-radius:8px; padding:9px 16px; font-size:13px; font-weight:600; font-family:inherit; cursor:pointer; transition:all .15s; white-space:nowrap; }
.btn-add:hover { background:var(--accent); color:#000; }

/* Toast */
.toast { position:fixed; bottom:24px; left:50%; transform:translateX(-50%); background:var(--surface2); border:1px solid var(--border2); padding:11px 18px; border-radius:10px; font-size:13px; font-weight:500; box-shadow:0 8px 30px rgba(0,0,0,.5); z-index:1000; opacity:0; transition:opacity .25s; pointer-events:none; }
.toast.show { opacity:1; }
.toast.success { border-color:var(--success); color:var(--success); }
.toast.error   { border-color:var(--danger);  color:var(--danger);  }
</style>
</head>
<body>

<header class="hdr">
  <h1>⚙ Settings</h1>
  <a href="index.php" class="back-btn">← Back to Creator</a>
</header>

<div class="page">

  <!-- Doctor Name -->
  <div class="card">
    <div class="card-title">🩺 Default Doctor / Clinic Name</div>
    <div class="input-row">
      <input type="text" id="doctorInput" value="<?= htmlspecialchars($doctorName) ?>" placeholder="e.g. Dr. Hala Behara">
      <button class="btn-save" onclick="saveDoctorName()">Save</button>
    </div>
  </div>

  <!-- Procedure Titles -->
  <div class="card">
    <div class="card-title">📋 Procedure Titles</div>
    <div class="list" id="titleList">
      <?php foreach ($titles as $t): ?>
      <div class="list-item" data-id="<?= $t['id'] ?>" id="title-<?= $t['id'] ?>">
        <span><?= htmlspecialchars($t['title']) ?></span>
        <button class="btn-del" onclick="deleteTitle(<?= $t['id'] ?>)">Delete</button>
      </div>
      <?php endforeach; ?>
      <?php if (empty($titles)): ?>
      <p class="list-empty" id="titleEmpty">No titles added yet.</p>
      <?php endif; ?>
    </div>
    <div class="add-row">
      <input type="text" id="newTitle" placeholder="Add new procedure title…" onkeydown="if(event.key==='Enter') addTitle()">
      <button class="btn-add" onclick="addTitle()">+ Add</button>
    </div>
  </div>

  <!-- Captions -->
  <div class="card">
    <div class="card-title">💬 Captions / Subtitles</div>
    <div class="list" id="captionList">
      <?php foreach ($captions as $c): ?>
      <div class="list-item" data-id="<?= $c['id'] ?>" id="caption-<?= $c['id'] ?>">
        <span><?= htmlspecialchars($c['caption']) ?></span>
        <button class="btn-del" onclick="deleteCaption(<?= $c['id'] ?>)">Delete</button>
      </div>
      <?php endforeach; ?>
      <?php if (empty($captions)): ?>
      <p class="list-empty" id="captionEmpty">No captions added yet.</p>
      <?php endif; ?>
    </div>
    <div class="add-row">
      <input type="text" id="newCaption" placeholder="Add new caption…" onkeydown="if(event.key==='Enter') addCaption()">
      <button class="btn-add" onclick="addCaption()">+ Add</button>
    </div>
  </div>

</div>

<div class="toast" id="toast"></div>

<script>
async function api(data) {
  const fd = new FormData();
  for (const [k,v] of Object.entries(data)) fd.append(k, v);
  const res  = await fetch('api.php', { method:'POST', body:fd });
  return res.json();
}

async function saveDoctorName() {
  const v = document.getElementById('doctorInput').value.trim();
  const r = await api({ action:'save_settings', doctor_name: v });
  showToast(r.success ? 'Doctor name saved!' : (r.error||'Error'), r.success?'success':'error');
}

async function addTitle() {
  const inp = document.getElementById('newTitle');
  const v   = inp.value.trim();
  if (!v) return;
  const r = await api({ action:'add_title', value: v });
  if (r.success && r.id) {
    inp.value = '';
    document.getElementById('titleEmpty')?.remove();
    const item = document.createElement('div');
    item.className = 'list-item'; item.id = 'title-'+r.id; item.dataset.id = r.id;
    item.innerHTML = `<span>${escHtml(v)}</span><button class="btn-del" onclick="deleteTitle(${r.id})">Delete</button>`;
    document.getElementById('titleList').appendChild(item);
    showToast('Title added!','success');
  } else { showToast(r.error||'Already exists','error'); }
}

async function deleteTitle(id) {
  const r = await api({ action:'delete_title', id });
  if (r.success) { document.getElementById('title-'+id)?.remove(); showToast('Deleted','success'); }
}

async function addCaption() {
  const inp = document.getElementById('newCaption');
  const v   = inp.value.trim();
  if (!v) return;
  const r = await api({ action:'add_caption', value: v });
  if (r.success && r.id) {
    inp.value = '';
    document.getElementById('captionEmpty')?.remove();
    const item = document.createElement('div');
    item.className = 'list-item'; item.id = 'caption-'+r.id; item.dataset.id = r.id;
    item.innerHTML = `<span>${escHtml(v)}</span><button class="btn-del" onclick="deleteCaption(${r.id})">Delete</button>`;
    document.getElementById('captionList').appendChild(item);
    showToast('Caption added!','success');
  } else { showToast(r.error||'Already exists','error'); }
}

async function deleteCaption(id) {
  const r = await api({ action:'delete_caption', id });
  if (r.success) { document.getElementById('caption-'+id)?.remove(); showToast('Deleted','success'); }
}

function escHtml(s) {
  return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function showToast(msg, type='') {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'toast' + (type?' '+type:'');
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2800);
}
</script>
</body>
</html>
