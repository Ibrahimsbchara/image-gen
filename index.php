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
<title>Collage Creator</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@700&family=Great+Vibes&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

:root {
  --bg:       #0a0a0a;
  --surface:  #141414;
  --surface2: #1e1e1e;
  --border:   #2c2c2c;
  --border2:  #3a3a3a;
  --accent:   #c9a96e;
  --accent2:  #e8c98e;
  --text:     #e2e2e2;
  --muted:    #888;
  --danger:   #e07070;
  --success:  #70c090;
  --radius:   12px;
}

*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
body { background: var(--bg); color: var(--text); font-family: 'Inter', sans-serif; font-size: 14px; min-height: 100vh; line-height: 1.5; }

/* ── Header ── */
.app-header {
  padding: 0 32px;
  height: 60px;
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
}
.app-header h1 { font-family: 'Playfair Display', serif; font-size: 20px; color: var(--accent); letter-spacing: .03em; }
.app-header p  { color: var(--muted); font-size: 12px; margin-top: 1px; }
.nav-links { display: flex; gap: 8px; }
.nav-btn {
  background: transparent; border: 1.5px solid var(--border2);
  color: var(--muted); padding: 7px 16px; border-radius: 8px;
  font-size: 13px; font-weight: 500; font-family: inherit;
  cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
  transition: all .15s;
}
.nav-btn:hover { border-color: var(--accent); color: var(--accent); }

/* ── Body layout ── */
.app-body { display: grid; grid-template-columns: 440px 1fr; height: calc(100vh - 60px); }

/* ── Left panel ── */
.panel-left {
  background: var(--surface); border-right: 1px solid var(--border);
  overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 18px;
}
.section-title {
  font-size: 10px; font-weight: 600; letter-spacing: .1em;
  text-transform: uppercase; color: var(--muted); margin-bottom: 10px;
}

/* ── Uploads ── */
.uploads { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.upload-box {
  border: 2px dashed var(--border2); border-radius: var(--radius);
  padding: 14px 10px; text-align: center; cursor: pointer;
  transition: border-color .2s, background .2s; position: relative;
  min-height: 120px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
}
.upload-box:hover { border-color: var(--accent); background: rgba(201,169,110,.04); }
.upload-box.has-image { border-style: solid; border-color: var(--accent); }
.upload-box input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
.upload-box .thumb { width: 100%; height: 80px; object-fit: cover; border-radius: 6px; display: none; }
.upload-box.has-image .thumb { display: block; }
.upload-box.has-image .upload-icon { display: none; }
.upload-icon { font-size: 22px; opacity: .4; }
.upload-label { font-size: 11px; font-weight: 600; color: var(--accent); }
.upload-sub { font-size: 10px; color: var(--muted); }

/* ── Angle ── */
.angle-toggle { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.angle-btn {
  border: 1.5px solid var(--border2); border-radius: 8px; padding: 9px 0;
  text-align: center; cursor: pointer; transition: all .15s;
  font-size: 12px; font-weight: 500; background: transparent; color: var(--muted);
}
.angle-btn:hover { border-color: var(--accent); color: var(--text); }
.angle-btn.active { border-color: var(--accent); background: rgba(201,169,110,.1); color: var(--accent); }
.angle-btn .angle-icon { font-size: 18px; display: block; margin-bottom: 3px; }

/* ── Templates ── */
.templates { display: grid; grid-template-columns: repeat(5, 1fr); gap: 7px; }
.tpl-card {
  cursor: pointer; border: 2px solid var(--border); border-radius: 10px;
  overflow: hidden; transition: border-color .15s, transform .1s; position: relative;
}
.tpl-card:hover { border-color: var(--border2); transform: translateY(-1px); }
.tpl-card.active { border-color: var(--accent); }
.tpl-card.active::after {
  content: '✓'; position: absolute; top: 3px; right: 4px;
  font-size: 9px; font-weight: 700; background: var(--accent); color: #000;
  width: 14px; height: 14px; border-radius: 50%; display: flex;
  align-items: center; justify-content: center; line-height: 14px; text-align: center;
}
.tpl-preview { width: 100%; aspect-ratio: 3/4; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 4px 3px; font-size: 5.5px; }
.tpl-preview .tpl-title { font-weight: 700; margin-bottom: 1px; }
.tpl-preview .tpl-script { font-size: 6.5px; margin-bottom: 3px; }
.tpl-preview .tpl-img-block { background: rgba(255,255,255,.18); height: 16px; width: 100%; margin-bottom: 2px; border-radius: 2px; }
.tpl-name { font-size: 8px; text-align: center; padding: 2px 0 3px; opacity: .7; }

.t1 .tpl-preview { background:#fff; color:#8b4123; } .t1 .tpl-script { color:#6e4840; font-family:'Great Vibes',cursive; font-size:7px; } .t1 .tpl-img-block { background:#ddd!important; border-radius:3px!important; } .t1 .tpl-name { background:#fff; color:#888; }
.t2 .tpl-preview { background:#0e0e0e; color:#c9a96e; } .t2 .tpl-script { color:#c9a96e; font-family:'Great Vibes',cursive; font-size:7px; } .t2 .tpl-img-block { background:#333!important; } .t2 .tpl-name { background:#0e0e0e; color:#c9a96e; }
.t3 .tpl-preview { background:#fdf3f3; color:#b05862; } .t3 .tpl-script { color:#946272; font-family:'Great Vibes',cursive; font-size:7px; } .t3 .tpl-img-block { background:#e8c0c4!important; border-radius:4px!important; } .t3 .tpl-name { background:#fdf3f3; color:#946272; }
.t4 .tpl-preview { background:#f7f7f7; color:#121212; } .t4 .tpl-script { color:#555; } .t4 .tpl-img-block { background:#ccc!important; border-radius:1px!important; } .t4 .tpl-name { background:#f7f7f7; color:#555; }
.t5 .tpl-preview { background:#0a1220; color:#fff; } .t5 .tpl-script { color:#4bdac4; font-family:'Great Vibes',cursive; font-size:7px; } .t5 .tpl-img-block { background:#1e3040!important; } .t5 .tpl-name { background:#0a1220; color:#4bdac4; }

/* ── Fields ── */
.fields { display: flex; flex-direction: column; gap: 9px; }
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; }
.field label { display: block; font-size: 10px; font-weight: 600; color: var(--muted); margin-bottom: 4px; letter-spacing: .04em; }

.field select, .field input[type=text] {
  width: 100%; background: var(--surface2); border: 1.5px solid var(--border);
  border-radius: 8px; color: var(--text); padding: 8px 11px;
  font-size: 13px; font-family: inherit; transition: border-color .15s; outline: none;
}
.field select { cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23888' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; padding-right: 28px; }
.field select:focus, .field input:focus { border-color: var(--accent); }
.field input::placeholder { color: var(--muted); }
.field select option { background: #1e1e1e; }
.field-gap { height: 4px; }

/* ── Generate button ── */
.btn-generate {
  width: 100%; background: var(--accent); color: #0a0a0a;
  border: none; border-radius: 10px; padding: 13px;
  font-size: 14px; font-weight: 700; font-family: inherit; cursor: pointer;
  transition: background .15s, transform .1s; letter-spacing: .04em;
}
.btn-generate:hover { background: var(--accent2); }
.btn-generate:active { transform: scale(.98); }
.btn-generate:disabled { opacity: .5; cursor: not-allowed; transform: none; }

/* ── Right panel ── */
.panel-right { display: flex; flex-direction: column; background: var(--bg); overflow: hidden; }
.preview-toolbar {
  display: flex; align-items: center; justify-content: space-between;
  padding: 14px 24px; border-bottom: 1px solid var(--border); flex-shrink: 0;
}
.preview-toolbar h2 { font-size: 11px; font-weight: 600; color: var(--muted); letter-spacing: .08em; text-transform: uppercase; }
.btn-download {
  background: transparent; border: 1.5px solid var(--accent); color: var(--accent);
  padding: 7px 18px; border-radius: 8px; font-size: 13px; font-weight: 600;
  font-family: inherit; cursor: pointer; transition: all .15s; display: none;
}
.btn-download:hover { background: var(--accent); color: #000; }
.btn-download.visible { display: inline-block; }
.preview-area { flex: 1; display: flex; align-items: center; justify-content: center; overflow: auto; padding: 28px; position: relative; }
.preview-empty { text-align: center; color: var(--muted); }
.preview-empty .big-icon { font-size: 48px; opacity: .15; margin-bottom: 14px; }
.preview-empty p { font-size: 14px; }
.preview-empty small { font-size: 12px; margin-top: 6px; display: block; }
#previewImg { max-height: 100%; max-width: 100%; border-radius: 10px; box-shadow: 0 20px 60px rgba(0,0,0,.7); display: none; }
.spinner { display: none; flex-direction: column; align-items: center; gap: 14px; color: var(--muted); }
.spinner.active { display: flex; }
.spinner-ring { width: 38px; height: 38px; border: 3px solid var(--border2); border-top-color: var(--accent); border-radius: 50%; animation: spin .8s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.toast { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%); background: var(--surface2); border: 1px solid var(--border2); padding: 11px 18px; border-radius: 10px; font-size: 13px; font-weight: 500; box-shadow: 0 8px 30px rgba(0,0,0,.5); z-index: 1000; opacity: 0; transition: opacity .25s; pointer-events: none; }
.toast.show { opacity: 1; }
.toast.error { border-color: var(--danger); color: var(--danger); }
.toast.success { border-color: var(--success); color: var(--success); }
</style>
</head>
<body>

<header class="app-header">
  <div>
    <h1>Collage Creator</h1>
    <p>Before &amp; After — Instagram Ready</p>
  </div>
  <div class="nav-links">
    <a href="history.php" class="nav-btn">🗂 History</a>
    <a href="settings.php" class="nav-btn">⚙ Settings</a>
  </div>
</header>

<div class="app-body">

  <!-- ── Left Panel ── -->
  <aside class="panel-left">

    <!-- 1. Upload -->
    <div>
      <div class="section-title">1. Upload Photos</div>
      <div class="uploads">
        <div class="upload-box" id="boxBefore">
          <input type="file" id="inputBefore" accept="image/*">
          <div class="upload-icon">📷</div>
          <div class="upload-label">BEFORE</div>
          <div class="upload-sub">Tap to upload</div>
          <img class="thumb" id="thumbBefore" alt="">
        </div>
        <div class="upload-box" id="boxAfter">
          <input type="file" id="inputAfter" accept="image/*">
          <div class="upload-icon">✨</div>
          <div class="upload-label">AFTER</div>
          <div class="upload-sub">Tap to upload</div>
          <img class="thumb" id="thumbAfter" alt="">
        </div>
      </div>
    </div>

    <!-- 2. Angle -->
    <div>
      <div class="section-title">2. Angle</div>
      <div class="angle-toggle">
        <button class="angle-btn active" data-angle="front" onclick="setAngle('front')">
          <span class="angle-icon">🔲</span>Front View
        </button>
        <button class="angle-btn" data-angle="side" onclick="setAngle('side')">
          <span class="angle-icon">⬜</span>Side Profile
        </button>
      </div>
    </div>

    <!-- 3. Template -->
    <div>
      <div class="section-title">3. Choose Style</div>
      <div class="templates">
        <div class="tpl-card t1 active" data-tpl="1" onclick="setTemplate(1)">
          <div class="tpl-preview"><div class="tpl-title">Title</div><div class="tpl-script">Dr. Name</div><div class="tpl-img-block"></div><div class="tpl-img-block"></div></div>
          <div class="tpl-name">Classic</div>
        </div>
        <div class="tpl-card t2" data-tpl="2" onclick="setTemplate(2)">
          <div class="tpl-preview"><div class="tpl-title">Title</div><div class="tpl-script">Dr. Name</div><div class="tpl-img-block"></div><div class="tpl-img-block"></div></div>
          <div class="tpl-name">Luxury</div>
        </div>
        <div class="tpl-card t3" data-tpl="3" onclick="setTemplate(3)">
          <div class="tpl-preview"><div class="tpl-title">Title</div><div class="tpl-script">Dr. Name</div><div class="tpl-img-block"></div><div class="tpl-img-block"></div></div>
          <div class="tpl-name">Rose</div>
        </div>
        <div class="tpl-card t4" data-tpl="4" onclick="setTemplate(4)">
          <div class="tpl-preview"><div class="tpl-title">Title</div><div class="tpl-script">Dr. Name</div><div class="tpl-img-block"></div><div class="tpl-img-block"></div></div>
          <div class="tpl-name">Minimal</div>
        </div>
        <div class="tpl-card t5" data-tpl="5" onclick="setTemplate(5)">
          <div class="tpl-preview"><div class="tpl-title">Title</div><div class="tpl-script">Dr. Name</div><div class="tpl-img-block"></div><div class="tpl-img-block"></div></div>
          <div class="tpl-name">Bold</div>
        </div>
      </div>
    </div>

    <!-- 4. Text -->
    <div>
      <div class="section-title">4. Customize Text</div>
      <div class="fields">

        <!-- Procedure title: dropdown + free text -->
        <div class="field">
          <label>PROCEDURE TITLE</label>
          <select id="selTitle" onchange="pickFromSelect('fTitle','selTitle')">
            <option value="">— Select saved title —</option>
            <?php foreach ($titles as $t): ?>
            <option value="<?= htmlspecialchars($t['title']) ?>"><?= htmlspecialchars($t['title']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="field-gap"></div>
          <input type="text" id="fTitle" value="<?= htmlspecialchars($titles[0]['title'] ?? 'Lips Filler') ?>" placeholder="Or type custom title">
        </div>

        <!-- Doctor name: pre-filled from settings -->
        <div class="field">
          <label>DOCTOR / CLINIC NAME</label>
          <input type="text" id="fName" value="<?= htmlspecialchars($doctorName) ?>" placeholder="e.g. Dr. Hala Behara">
        </div>

        <!-- Subtitle/caption: dropdown + free text -->
        <div class="field">
          <label>SUBTITLE / CAPTION</label>
          <select id="selCaption" onchange="pickFromSelect('fSub','selCaption')">
            <option value="">— Select saved caption —</option>
            <?php foreach ($captions as $c): ?>
            <option value="<?= htmlspecialchars($c['caption']) ?>"><?= htmlspecialchars($c['caption']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="field-gap"></div>
          <input type="text" id="fSub" value="" placeholder="Or type custom caption">
        </div>

        <div class="field-row">
          <div class="field">
            <label>BEFORE LABEL</label>
            <input type="text" id="fBefore" value="Before">
          </div>
          <div class="field">
            <label>AFTER LABEL</label>
            <input type="text" id="fAfter" value="After">
          </div>
        </div>

      </div>
    </div>

    <button class="btn-generate" id="btnGenerate" onclick="generate()">
      ✦ Generate Collage
    </button>

  </aside>

  <!-- ── Right Panel ── -->
  <main class="panel-right">
    <div class="preview-toolbar">
      <h2>Preview</h2>
      <button class="btn-download" id="btnDownload" onclick="download()">⬇ Save Image</button>
    </div>
    <div class="preview-area" id="previewArea">
      <div class="preview-empty" id="emptyState">
        <div class="big-icon">🖼</div>
        <p>Your collage will appear here</p>
        <small>Upload photos and click Generate</small>
      </div>
      <div class="spinner" id="spinner">
        <div class="spinner-ring"></div>
        <span>Generating…</span>
      </div>
      <img id="previewImg" alt="Preview">
    </div>
  </main>

</div>

<div class="toast" id="toast"></div>

<script>
let currentAngle    = 'front';
let currentTemplate = 1;
let beforeFile      = null;
let afterFile       = null;

document.getElementById('inputBefore').addEventListener('change', function() { handleFile(this,'before'); });
document.getElementById('inputAfter').addEventListener('change',  function() { handleFile(this,'after');  });

function handleFile(input, side) {
  if (!input.files[0]) return;
  const file = input.files[0];
  const thumb = document.getElementById('thumb'  + (side==='before'?'Before':'After'));
  const box   = document.getElementById('box'    + (side==='before'?'Before':'After'));
  const reader = new FileReader();
  reader.onload = e => { thumb.src = e.target.result; box.classList.add('has-image'); };
  reader.readAsDataURL(file);
  if (side==='before') beforeFile=file; else afterFile=file;
}

function pickFromSelect(inputId, selectId) {
  const v = document.getElementById(selectId).value;
  if (v) document.getElementById(inputId).value = v;
}

function setAngle(a) {
  currentAngle = a;
  document.querySelectorAll('.angle-btn').forEach(b => b.classList.toggle('active', b.dataset.angle===a));
}

function setTemplate(n) {
  currentTemplate = n;
  document.querySelectorAll('.tpl-card').forEach(c => c.classList.toggle('active', +c.dataset.tpl===n));
}

function buildFormData(action) {
  const fd = new FormData();
  fd.append('action',       action);
  fd.append('template',     currentTemplate);
  fd.append('angle',        currentAngle);
  fd.append('title',        document.getElementById('fTitle').value);
  fd.append('name',         document.getElementById('fName').value);
  fd.append('subtitle',     document.getElementById('fSub').value);
  fd.append('before_label', document.getElementById('fBefore').value);
  fd.append('after_label',  document.getElementById('fAfter').value);
  fd.append('before', beforeFile, 'before.jpg');
  fd.append('after',  afterFile,  'after.jpg');
  return fd;
}

async function callGenerate(action) {
  if (!beforeFile || !afterFile) { showToast('Upload both Before and After photos first.','error'); return null; }
  const res  = await fetch('generate.php', { method:'POST', body: buildFormData(action) });
  const text = await res.text();
  try { return JSON.parse(text); }
  catch(_) { showToast('PHP error: ' + text.replace(/<[^>]+>/g,'').substring(0,120),'error'); return null; }
}

async function generate() {
  const btn = document.getElementById('btnGenerate');
  btn.disabled = true; btn.textContent = 'Generating…';
  document.getElementById('emptyState').style.display  = 'none';
  document.getElementById('previewImg').style.display  = 'none';
  document.getElementById('spinner').classList.add('active');
  document.getElementById('btnDownload').classList.remove('visible');

  try {
    const data = await callGenerate('preview');
    if (!data) return;
    if (data.error) { showToast(data.error,'error'); return; }
    const img = document.getElementById('previewImg');
    img.src = data.image;
    img.style.display = 'block';
    document.getElementById('btnDownload').classList.add('visible');
    showToast('Collage generated!','success');
  } catch(e) { showToast('Cannot reach server. Is PHP running?','error'); }
  finally {
    document.getElementById('spinner').classList.remove('active');
    btn.disabled = false; btn.textContent = '✦ Generate Collage';
  }
}

async function download() {
  const btn = document.getElementById('btnDownload');
  btn.disabled = true; btn.textContent = 'Saving…';
  try {
    const data = await callGenerate('save');
    if (!data) return;
    if (data.success) {
      const a = document.createElement('a');
      a.href = data.url; a.download = data.filename;
      document.body.appendChild(a); a.click(); document.body.removeChild(a);
      showToast('Saved: ' + data.filename,'success');
    } else { showToast(data.error || 'Save failed','error'); }
  } catch(e) { showToast('Save error.','error'); }
  finally { btn.disabled = false; btn.textContent = '⬇ Save Image'; }
}

function showToast(msg, type='') {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'toast' + (type?' '+type:'');
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3200);
}

document.addEventListener('keydown', e => { if ((e.ctrlKey||e.metaKey) && e.key==='Enter') generate(); });
</script>
</body>
</html>
