<?php
require_once __DIR__ . '/db.php';
$generations = getGenerations();
$tplNames = ['1'=>'Classic','2'=>'Luxury','3'=>'Rose','4'=>'Minimal','5'=>'Bold'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>History — Collage Creator</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
:root {
  --bg:#0a0a0a; --surface:#141414; --surface2:#1e1e1e; --border:#2c2c2c; --border2:#3a3a3a;
  --accent:#c9a96e; --accent2:#e8c98e; --text:#e2e2e2; --muted:#888; --danger:#e07070; --success:#70c090;
}
body { background:var(--bg); color:var(--text); font-family:'Inter',sans-serif; font-size:14px; min-height:100vh; }

/* Header */
.hdr { height:60px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 32px; }
.hdr-left { display:flex; align-items:center; gap:16px; }
.hdr h1 { font-family:'Playfair Display',serif; font-size:20px; color:var(--accent); }
.hdr .count { font-size:12px; color:var(--muted); background:var(--surface2); border:1px solid var(--border); padding:3px 10px; border-radius:20px; }
.back-btn { text-decoration:none; color:var(--muted); font-size:13px; font-weight:500; border:1.5px solid var(--border2); padding:7px 16px; border-radius:8px; transition:all .15s; }
.back-btn:hover { border-color:var(--accent); color:var(--accent); }

/* Toolbar */
.toolbar { padding:16px 32px; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:12px; }
.toolbar input { background:var(--surface2); border:1.5px solid var(--border); border-radius:8px; color:var(--text); padding:8px 14px; font-size:13px; font-family:inherit; outline:none; width:260px; transition:border-color .15s; }
.toolbar input:focus { border-color:var(--accent); }
.toolbar input::placeholder { color:var(--muted); }
.filter-btn { background:transparent; border:1.5px solid var(--border2); color:var(--muted); border-radius:8px; padding:8px 14px; font-size:12px; font-family:inherit; cursor:pointer; transition:all .15s; }
.filter-btn:hover, .filter-btn.active { border-color:var(--accent); color:var(--accent); }

/* Empty state */
.empty-state { display:flex; flex-direction:column; align-items:center; justify-content:center; height:calc(100vh - 180px); gap:16px; color:var(--muted); }
.empty-state .icon { font-size:60px; opacity:.15; }
.empty-state p { font-size:15px; }
.empty-state a { color:var(--accent); text-decoration:none; font-size:13px; border:1.5px solid var(--accent); padding:9px 20px; border-radius:8px; transition:all .15s; }
.empty-state a:hover { background:var(--accent); color:#000; }

/* Grid */
.grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap:16px; padding:24px 32px; }

/* Card */
.card {
  background:var(--surface); border:1px solid var(--border); border-radius:14px;
  overflow:hidden; cursor:pointer; transition:transform .15s, border-color .15s;
  position:relative;
}
.card:hover { transform:translateY(-3px); border-color:var(--border2); }
.card-thumb {
  position:relative; overflow:hidden; background:#111;
  aspect-ratio: 4/5;
}
.card-thumb img { width:100%; height:100%; object-fit:cover; display:block; transition:transform .3s; }
.card:hover .card-thumb img { transform:scale(1.03); }

/* Card overlay on hover */
.card-overlay {
  position:absolute; inset:0; background:rgba(0,0,0,.65);
  display:flex; align-items:center; justify-content:center; gap:10px;
  opacity:0; transition:opacity .2s;
}
.card:hover .card-overlay { opacity:1; }
.ov-btn {
  background:rgba(255,255,255,.12); border:1.5px solid rgba(255,255,255,.3);
  color:#fff; border-radius:8px; padding:9px 14px; font-size:12px; font-weight:600;
  font-family:inherit; cursor:pointer; backdrop-filter:blur(4px); transition:all .15s;
}
.ov-btn:hover { background:rgba(255,255,255,.2); }
.ov-btn.danger:hover { background:rgba(224,112,112,.25); border-color:var(--danger); color:var(--danger); }

/* Card body */
.card-body { padding:12px 14px; }
.card-title-text { font-size:13px; font-weight:600; color:var(--text); margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.card-meta { font-size:11px; color:var(--muted); display:flex; gap:8px; flex-wrap:wrap; }
.badge { background:var(--surface2); border:1px solid var(--border); padding:2px 7px; border-radius:4px; font-size:10px; color:var(--muted); }

/* Modal */
.modal-overlay {
  position:fixed; inset:0; background:rgba(0,0,0,.85); z-index:100;
  display:none; align-items:center; justify-content:center; padding:24px;
}
.modal-overlay.open { display:flex; }
.modal { position:relative; max-width:90vw; max-height:90vh; display:flex; flex-direction:column; align-items:center; gap:16px; }
.modal img { max-width:100%; max-height:75vh; border-radius:12px; box-shadow:0 24px 80px rgba(0,0,0,.8); object-fit:contain; }
.modal-actions { display:flex; gap:10px; }
.modal-btn { border:1.5px solid var(--border2); background:var(--surface); color:var(--text); border-radius:8px; padding:9px 20px; font-size:13px; font-weight:600; font-family:inherit; cursor:pointer; transition:all .15s; text-decoration:none; display:inline-block; }
.modal-btn:hover { border-color:var(--accent); color:var(--accent); }
.modal-btn.danger:hover { border-color:var(--danger); color:var(--danger); }
.modal-close { position:absolute; top:-12px; right:-12px; background:var(--surface2); border:1px solid var(--border2); color:var(--muted); width:30px; height:30px; border-radius:50%; font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .15s; }
.modal-close:hover { border-color:var(--danger); color:var(--danger); }
.modal-info { font-size:12px; color:var(--muted); text-align:center; }

/* Toast */
.toast { position:fixed; bottom:24px; left:50%; transform:translateX(-50%); background:var(--surface2); border:1px solid var(--border2); padding:11px 18px; border-radius:10px; font-size:13px; font-weight:500; box-shadow:0 8px 30px rgba(0,0,0,.5); z-index:200; opacity:0; transition:opacity .25s; pointer-events:none; }
.toast.show { opacity:1; }
.toast.success { border-color:var(--success); color:var(--success); }
.toast.error   { border-color:var(--danger);  color:var(--danger);  }
</style>
</head>
<body>

<header class="hdr">
  <div class="hdr-left">
    <h1>🗂 History</h1>
    <span class="count" id="countBadge"><?= count($generations) ?> collages</span>
  </div>
  <a href="index.php" class="back-btn">← Back to Creator</a>
</header>

<div class="toolbar">
  <input type="text" id="searchInput" placeholder="🔍  Search by title, name…" oninput="filterCards()">
  <button class="filter-btn active" data-filter="all"   onclick="setFilter('all',this)">All</button>
  <button class="filter-btn"        data-filter="front" onclick="setFilter('front',this)">Front</button>
  <button class="filter-btn"        data-filter="side"  onclick="setFilter('side',this)">Side</button>
</div>

<?php if (empty($generations)): ?>
<div class="empty-state">
  <div class="icon">🖼</div>
  <p>No collages saved yet</p>
  <a href="index.php">Create your first collage</a>
</div>
<?php else: ?>

<div class="grid" id="grid">
  <?php foreach ($generations as $g):
    $exists = file_exists(__DIR__ . '/output/' . $g['filename']);
    $imgUrl  = 'output/' . htmlspecialchars($g['filename']);
    $tplName = $tplNames[$g['template']] ?? 'Custom';
    $dateStr = date('d M Y, H:i', strtotime($g['created_at']));
    $searchData = strtolower(($g['title']??'') . ' ' . ($g['name']??'') . ' ' . ($g['subtitle']??''));
  ?>
  <div class="card" data-id="<?= $g['id'] ?>" data-angle="<?= $g['angle'] ?>" data-search="<?= htmlspecialchars($searchData) ?>"
       onclick="openModal(<?= $g['id'] ?>, '<?= $imgUrl ?>', '<?= htmlspecialchars(addslashes($g['title']??'')) ?>', '<?= htmlspecialchars(addslashes($g['name']??'')) ?>', '<?= $dateStr ?>', '<?= $tplName ?>', '<?= $g['angle'] ?>')">
    <div class="card-thumb">
      <?php if ($exists): ?>
      <img src="<?= $imgUrl ?>" alt="Collage" loading="lazy">
      <?php else: ?>
      <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#444;font-size:12px;">File missing</div>
      <?php endif; ?>
      <div class="card-overlay">
        <button class="ov-btn" onclick="event.stopPropagation(); downloadFile('<?= $imgUrl ?>','<?= htmlspecialchars($g['filename']) ?>')">⬇ Download</button>
        <button class="ov-btn danger" onclick="event.stopPropagation(); deleteGen(<?= $g['id'] ?>, this)">🗑 Delete</button>
      </div>
    </div>
    <div class="card-body">
      <div class="card-title-text"><?= htmlspecialchars($g['title'] ?: 'Untitled') ?></div>
      <div class="card-meta">
        <span><?= $dateStr ?></span>
        <span class="badge"><?= ucfirst($g['angle']) ?></span>
        <span class="badge"><?= $tplName ?></span>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php endif; ?>

<!-- Preview Modal -->
<div class="modal-overlay" id="modal" onclick="closeModal(event)">
  <div class="modal" id="modalContent">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <img id="modalImg" src="" alt="Preview">
    <div class="modal-info" id="modalInfo"></div>
    <div class="modal-actions">
      <a id="modalDownload" href="#" download class="modal-btn">⬇ Download</a>
      <button id="modalDelete" class="modal-btn danger" onclick="deleteFromModal()">🗑 Delete</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
let activeFilter = 'all';
let modalGenId   = null;

function openModal(id, url, title, name, date, tpl, angle) {
  modalGenId = id;
  document.getElementById('modalImg').src      = url;
  document.getElementById('modalInfo').textContent = `${title || 'Untitled'} · ${name || ''} · ${date} · ${tpl} · ${angle}`;
  const dl = document.getElementById('modalDownload');
  dl.href = url;
  dl.download = url.split('/').pop();
  document.getElementById('modal').classList.add('open');
}

function closeModal(e) {
  if (!e || e.target === document.getElementById('modal')) {
    document.getElementById('modal').classList.remove('open');
    document.getElementById('modalImg').src = '';
    modalGenId = null;
  }
}
document.addEventListener('keydown', e => { if (e.key==='Escape') closeModal({}); });

async function deleteGen(id, btn) {
  if (!confirm('Delete this collage?')) return;
  const fd = new FormData(); fd.append('action','delete_generation'); fd.append('id', id);
  const r  = await fetch('api.php',{method:'POST',body:fd}).then(r=>r.json());
  if (r.success) {
    document.querySelector(`.card[data-id="${id}"]`)?.remove();
    updateCount();
    showToast('Deleted','success');
  } else { showToast(r.error||'Error','error'); }
}

async function deleteFromModal() {
  if (!modalGenId) return;
  const id = modalGenId;
  closeModal({});
  await deleteGen(id, null);
}

function downloadFile(url, filename) {
  const a = document.createElement('a'); a.href=url; a.download=filename;
  document.body.appendChild(a); a.click(); document.body.removeChild(a);
}

function filterCards() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  document.querySelectorAll('.card').forEach(c => {
    const matchSearch = !q || c.dataset.search.includes(q);
    const matchFilter = activeFilter==='all' || c.dataset.angle===activeFilter;
    c.style.display = (matchSearch && matchFilter) ? '' : 'none';
  });
  updateCount();
}

function setFilter(f, btn) {
  activeFilter = f;
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.toggle('active', b===btn));
  filterCards();
}

function updateCount() {
  const visible = document.querySelectorAll('.card:not([style*="display: none"])').length;
  document.getElementById('countBadge').textContent = visible + ' collages';
}

function showToast(msg, type='') {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'toast' + (type?' '+type:'');
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'), 2800);
}
</script>
</body>
</html>
