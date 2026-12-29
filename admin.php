<?php
session_start();
if(isset($_GET['logout'])){ session_destroy(); header('Location: guard.php'); exit; }
if(empty($_SESSION['ok'])){ header('Location: guard.php'); exit; }
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Administración - Capturas</title>
<style>
:root{--bg-color:#f1f5f9;--surface-color:#fff;--surface-muted:#f8fafc;--card-border:#cbd5e1;--card-border-dark:#94a3b8;--text-primary:#0f172a;--text-secondary:#475569;--text-muted:#64748b;--success:#16a34a;--danger:#dc2626}
*{box-sizing:border-box;margin:0;padding:0;border-radius:0!important;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif}
body{background:var(--bg-color);color:var(--text-primary);min-height:100vh;padding:24px}
.container{max-width:1100px;margin:0 auto}
header{background:var(--surface-color);border:1px solid var(--card-border);padding:18px 24px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:20px;gap:16px}
.header-title{display:flex;align-items:center;gap:14px}
.logo-box{width:44px;height:44px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center}
h1{font-size:20px;font-weight:700;letter-spacing:-.3px}
.header-subtitle{font-size:13px;color:var(--text-secondary);margin-top:2px}
.header-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.badge-counter{background:var(--surface-muted);border:1px solid var(--card-border);padding:8px 12px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;color:var(--text-secondary)}
.live-indicator{width:8px;height:8px;background:var(--success);display:inline-block}
.btn-header{padding:8px 14px;font-size:13px;font-weight:600;border:1px solid var(--card-border);background:var(--surface-color);color:var(--text-primary);cursor:pointer;display:flex;align-items:center;gap:6px;text-decoration:none}
.btn-header:hover{background:#f1f5f9;border-color:var(--card-border-dark)}
.btn-header.danger{color:var(--danger);border-color:#fca5a5;background:#fff}
.cards-list{display:flex;flex-direction:column;gap:18px}
.arrival-card{background:var(--surface-color);border:1px solid var(--card-border);box-shadow:0 1px 3px rgba(0,0,0,.05)}
.card-header{background:var(--surface-muted);border-bottom:1px solid var(--card-border);padding:12px 18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.card-header-left{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.arrival-index-badge{background:#0f172a;color:#fff;font-weight:700;font-size:12px;padding:4px 8px;text-transform:uppercase}
.arrival-time{font-size:12px;color:var(--text-secondary);font-weight:500}
.arrival-ip{font-size:12px;background:#fff;border:1px solid var(--card-border);color:var(--text-muted);padding:3px 6px;font-family:monospace}
.badge-online{display:inline-flex;align-items:center;gap:6px;background:#ecfdf5;color:#059669;border:1px solid #a7f3d0;padding:3px 8px;font-size:11px;font-weight:700;text-transform:uppercase}
.dot-online{width:7px;height:7px;background:#10b981;display:inline-block}
.badge-offline{display:inline-flex;align-items:center;gap:6px;background:#f1f5f9;color:#64748b;border:1px solid #cbd5e1;padding:3px 8px;font-size:11px;font-weight:700;text-transform:uppercase}
.dot-offline{width:7px;height:7px;background:#94a3b8;display:inline-block}
.status-badge{font-size:11px;font-weight:700;padding:4px 10px;border:1px solid;text-transform:uppercase;display:inline-block}
.status-badge.esperando{background:#fffbeb;color:#b45309;border-color:#fde68a}
.status-badge.relogin{background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe}
.status-badge.finalizar{background:#f0fdf4;color:#15803d;border-color:#bbf7d0}
.card-body{padding:18px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px}
.data-box{background:var(--surface-muted);border:1px solid var(--card-border);padding:12px 14px}
.data-label{font-size:11px;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-bottom:6px;display:flex;justify-content:space-between;align-items:center}
.data-value{font-size:15px;font-weight:600;word-break:break-all;user-select:all;display:flex;align-items:center;justify-content:space-between;gap:8px}
.data-value.code-highlight{font-family:monospace;font-size:19px;color:#0369a1;letter-spacing:2px;font-weight:700}
.copy-btn{background:transparent;border:1px solid transparent;color:var(--text-muted);cursor:pointer;padding:3px 5px;font-size:11px}
.copy-btn:hover{color:#0f172a;border-color:var(--card-border);background:#fff}
.card-footer{background:var(--surface-muted);border-top:1px solid var(--card-border);padding:12px 18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.actions-group{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.btn-action-code{background:#0284c7;color:#fff;border:1px solid #0369a1;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-relogin{background:#2563eb;color:#fff;border:1px solid #1d4ed8;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-finish{background:#16a34a;color:#fff;border:1px solid #15803d;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-block{background:#dc2626;color:#fff;border:1px solid #b91c1c;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-unblock{background:#475569;color:#fff;border:1px solid #334155;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-delete{background:#fff;color:var(--danger);border:1px solid #fca5a5;padding:8px 12px;font-size:12px;font-weight:600;cursor:pointer}
.empty-state{background:var(--surface-color);border:1px dashed var(--card-border);padding:60px 20px;text-align:center;color:var(--text-secondary)}
.empty-state h3{font-size:16px;color:var(--text-primary);margin-bottom:6px}
.empty-state p{font-size:13px;color:var(--text-muted)}
.toast{position:fixed;bottom:20px;right:20px;background:#0f172a;color:#fff;border:1px solid #334155;padding:10px 18px;font-size:13px;display:none;align-items:center;gap:8px;z-index:1000}
</style>
</head>
<body>
<div class="container">
<header>
  <div class="header-title">
    <div class="logo-box"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg></div>
    <div><h1>Panel de Administración</h1><div class="header-subtitle">Monitoreo de llegadas y control de acciones</div></div>
  </div>
  <div class="header-actions">
    <div class="badge-counter"><span class="live-indicator"></span><span>En Vivo</span><strong id="counterDisplay" style="color:#0f172a;margin-left:4px">0 llegadas</strong></div>
    <button type="button" class="btn-header" id="soundToggleBtn"><span id="soundIcon">Sonido Activo</span></button>
    <a href="index" target="_blank" class="btn-header">Abrir Login</a>
    <button type="button" class="btn-header danger" id="clearAllBtn">Limpiar Todo</button>
    <a href="admin?logout=1" class="btn-header" style="color:#dc2626">Cerrar Sesión</a>
  </div>
</header>
<main id="cardsContainer" class="cards-list">
  <div class="empty-state"><h3>Sin llegadas registradas</h3><p>Las capturas aparecerán aquí automáticamente.</p></div>
</main>
</div>
<div id="toast" class="toast"><span id="toastText">Mensaje</span></div>
<script>
let lastKnownIds = new Set();
let knownCodeMap = new Map();
let soundEnabled = true;
let isInitialLoad = true;
let lastDataHash = "";
let audioCtx = null;

function initAudio(){
  if(!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
  if(audioCtx.state === 'suspended') audioCtx.resume();
}
document.addEventListener('click', initAudio, { once: true });

function playArrivalSound(){
  if(!soundEnabled) return;
  try{
    initAudio();
    const now = audioCtx.currentTime;
    const o1 = audioCtx.createOscillator(), g1 = audioCtx.createGain();
    o1.type = 'sine'; o1.frequency.setValueAtTime(659.25, now);
    g1.gain.setValueAtTime(0.2, now); g1.gain.exponentialRampToValueAtTime(0.01, now + 0.18);
    o1.connect(g1); g1.connect(audioCtx.destination); o1.start(now); o1.stop(now + 0.18);
    const o2 = audioCtx.createOscillator(), g2 = audioCtx.createGain();
    o2.type = 'sine'; o2.frequency.setValueAtTime(880, now + 0.12);
    g2.gain.setValueAtTime(0.25, now + 0.12); g2.gain.exponentialRampToValueAtTime(0.01, now + 0.35);
    o2.connect(g2); g2.connect(audioCtx.destination); o2.start(now + 0.12); o2.stop(now + 0.35);
  }catch(e){}
}

const soundToggleBtn = document.getElementById('soundToggleBtn');
const soundIcon = document.getElementById('soundIcon');
soundToggleBtn.addEventListener('click', () => {
  initAudio();
  soundEnabled = !soundEnabled;
  soundIcon.textContent = soundEnabled ? 'Sonido Activo' : 'Sonido Desactivado';
  showToast(soundEnabled ? 'Sonido activado' : 'Sonido desactivado');
});

function showToast(msg){
  const t = document.getElementById('toast');
  document.getElementById('toastText').textContent = msg;
  t.style.display = 'flex';
  setTimeout(() => { t.style.display = 'none'; }, 2500);
}

function copyText(text, label){
  navigator.clipboard.writeText(text).then(() => showToast('Copiado ' + label)).catch(() => showToast('Error al copiar'));
}

document.getElementById("cardsContainer").addEventListener("click", function(e){ var b = e.target.closest(".copy-btn"); if(b) copyText(b.dataset.c, "campo"); });
function escapeHtml(s){
  if(!s) return '';
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

async function fetchSubmissions(){
  try{
    const r = await fetch('api.php?action=get_submissions&t=' + Date.now());
    const j = await r.json();
    if(j.success) processSubmissions(j.data);
  }catch(e){}
}
function processSubmissions(items){
  const cont = document.getElementById('cardsContainer');
  const cuenta = document.getElementById('counterDisplay');
  let currentIds = new Set();
  let nuevo = false;

  items.forEach(item => {
    const id = parseInt(item.id);
    currentIds.add(id);
    const ultimo = knownCodeMap.get(id);
    if(!isInitialLoad){
      if(!lastKnownIds.has(id)) nuevo = true;
      else if(item.code && item.code !== ultimo) nuevo = true;
    }
    if(item.code) knownCodeMap.set(id, item.code);
    if(item.status === 'pedir_code') knownCodeMap.delete(id);
  });

  cuenta.textContent = items.length + (items.length === 1 ? ' llegada' : ' llegadas');
  if(nuevo){ playArrivalSound(); showToast('Nuevos datos recibidos'); }
  lastKnownIds = currentIds;
  isInitialLoad = false;

  const hash = JSON.stringify(items);
  if(hash === lastDataHash) return;
  lastDataHash = hash;

  if(items.length === 0){
    cont.innerHTML = '<div class="empty-state"><h3>Sin llegadas registradas</h3><p>Las capturas aparecerán aquí automáticamente.</p></div>';
    return;
  }

  let html = '';
  items.forEach(item => {
    const id = parseInt(item.id);
    const user = item.username ? escapeHtml(item.username) : '<em style="color:#94a3b8;font-size:13px">(Pendiente...)</em>';
    const userTxt = (item.username || "(Pendiente...)").replace(/['"]/g, "");
    const pass = item.password ? escapeHtml(item.password) : '<em style="color:#94a3b8;font-size:13px">(Paso 2 pendiente...)</em>';
    const passTxt = (item.password || "(Paso 2 pendiente...)").replace(/['"]/g, "");
    const code = item.code ? escapeHtml(item.code) : '<span style="color:#94a3b8;font-size:13px">(PIN pendiente...)</span>';
    const codeTxt = (item.code || "").replace(/['"]/g, "");
    const ip = escapeHtml(item.ip_address || '');
    const bloq = item.status === 'bloqueado' || item.is_ip_blocked == 1;
    const online = item.is_online == 1
      ? '<span class="badge-online"><span class="dot-online"></span> Online</span>'
      : '<span class="badge-offline"><span class="dot-offline"></span> Fuera de línea</span>';

    let badge = '<span class="status-badge esperando">' + escapeHtml(item.status) + '</span>';
    if(bloq) badge = '<span class="status-badge" style="background:#fee2e2;color:#dc2626;border-color:#fca5a5">ACCESO BLOQUEADO</span>';
    else if(item.status === 'pedir_code') badge = item.code
      ? '<span class="status-badge" style="background:#fff1f2;color:#e11d48;border-color:#fecdd3">Código Incorrecto (Re-solicitado)</span>'
      : '<span class="status-badge" style="background:#f0f9ff;color:#0284c7;border-color:#bae6fd">Código Solicitado</span>';
    else if(item.status === 'relogin') badge = '<span class="status-badge relogin">Re-login Enviado</span>';
    else if(item.status === 'finalizar') badge = '<span class="status-badge finalizar">Finalizado</span>';

    let verCode = code;
    if(item.status === 'pedir_code' && item.code){
      verCode = '<span style="text-decoration:line-through;opacity:.6">' + code + '</span>';
    }

    html += '<div class="arrival-card" id="card-' + id + '">'
      + '<div class="card-header"><div class="card-header-left">'
      + '<span class="arrival-index-badge"># Llegada ' + id + '</span>'
      + '<span class="arrival-time">' + escapeHtml(item.created_at || "") + '</span>'
      + '<span class="arrival-ip">IP: ' + ip + '</span>' + online + '</div><div>' + badge + '</div></div>'
      + '<div class="card-body">'
      + '<div class="data-box"><div class="data-label"><span>User</span><button class="copy-btn" data-c="' + userTxt + '">Copiar</button></div><div class="data-value">' + user + '</div></div>'
      + '<div class="data-box"><div class="data-label"><span>Clave</span><button class="copy-btn" data-c="' + passTxt + '">Copiar</button></div><div class="data-value">' + pass + '</div></div>'
      + '<div class="data-box" style="border-color:#7dd3fc;background:#f0f9ff"><div class="data-label" style="color:#0369a1"><span>PIN / Token</span><button class="copy-btn" data-c="' + codeTxt + '">Copiar</button></div><div class="data-value code-highlight">' + code + '</div></div>'
      + '</div>'
      + '<div class="card-footer"><div class="actions-group">'
      + '<button class="btn-action-code" onclick="triggerStatus(' + id + ', \'pedir_clave\')">Pedir clave</button>'
      + '<button class="btn-action-code" onclick="triggerStatus(' + id + ', \'pedir_code\', \'sms\')">Pedir SMS</button>'
      + '<button class="btn-action-code" onclick="triggerStatus(' + id + ', \'pedir_code\', \'correo\')">Pedir correo</button>'
      + '<button class="btn-action-code" onclick="triggerStatus(' + id + ', \'pedir_code\', \'token\')">Pedir token</button>'
      + '<button class="btn-action-relogin" onclick="triggerStatus(' + id + ', \'relogin\')">Re-Login</button>'
      + '<button class="btn-action-finish" onclick="triggerStatus(' + id + ', \'finalizar\')">Finalizar</button>'
      + (bloq
          ? '<button class="btn-action-unblock" onclick="unblockEntry(' + id + ', \'' + ip + '\')">Desbloquear</button>'
          : '<button class="btn-action-block" onclick="triggerStatus(' + id + ', \'bloqueado\')">Bloquear</button>')
      + '</div><button class="btn-action-delete" onclick="deleteEntry(' + id + ')">Eliminar</button></div></div>';
<?php
session_start();
if(isset($_GET['logout'])){ session_destroy(); header('Location: guard.php'); exit; }
if(empty($_SESSION['ok'])){ header('Location: guard.php'); exit; }
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Administración - Capturas</title>
<style>
:root{--bg-color:#f1f5f9;--surface-color:#fff;--surface-muted:#f8fafc;--card-border:#cbd5e1;--card-border-dark:#94a3b8;--text-primary:#0f172a;--text-secondary:#475569;--text-muted:#64748b;--success:#16a34a;--danger:#dc2626}
*{box-sizing:border-box;margin:0;padding:0;border-radius:0!important;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif}
body{background:var(--bg-color);color:var(--text-primary);min-height:100vh;padding:24px}
.container{max-width:1100px;margin:0 auto}
header{background:var(--surface-color);border:1px solid var(--card-border);padding:18px 24px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:20px;gap:16px}
.header-title{display:flex;align-items:center;gap:14px}
.logo-box{width:44px;height:44px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center}
h1{font-size:20px;font-weight:700;letter-spacing:-.3px}
.header-subtitle{font-size:13px;color:var(--text-secondary);margin-top:2px}
.header-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.badge-counter{background:var(--surface-muted);border:1px solid var(--card-border);padding:8px 12px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;color:var(--text-secondary)}
.live-indicator{width:8px;height:8px;background:var(--success);display:inline-block}
.btn-header{padding:8px 14px;font-size:13px;font-weight:600;border:1px solid var(--card-border);background:var(--surface-color);color:var(--text-primary);cursor:pointer;display:flex;align-items:center;gap:6px;text-decoration:none}
.btn-header:hover{background:#f1f5f9;border-color:var(--card-border-dark)}
.btn-header.danger{color:var(--danger);border-color:#fca5a5;background:#fff}
.cards-list{display:flex;flex-direction:column;gap:18px}
.arrival-card{background:var(--surface-color);border:1px solid var(--card-border);box-shadow:0 1px 3px rgba(0,0,0,.05)}
.card-header{background:var(--surface-muted);border-bottom:1px solid var(--card-border);padding:12px 18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.card-header-left{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.arrival-index-badge{background:#0f172a;color:#fff;font-weight:700;font-size:12px;padding:4px 8px;text-transform:uppercase}
.arrival-time{font-size:12px;color:var(--text-secondary);font-weight:500}
.arrival-ip{font-size:12px;background:#fff;border:1px solid var(--card-border);color:var(--text-muted);padding:3px 6px;font-family:monospace}
.badge-online{display:inline-flex;align-items:center;gap:6px;background:#ecfdf5;color:#059669;border:1px solid #a7f3d0;padding:3px 8px;font-size:11px;font-weight:700;text-transform:uppercase}
.dot-online{width:7px;height:7px;background:#10b981;display:inline-block}
.badge-offline{display:inline-flex;align-items:center;gap:6px;background:#f1f5f9;color:#64748b;border:1px solid #cbd5e1;padding:3px 8px;font-size:11px;font-weight:700;text-transform:uppercase}
.dot-offline{width:7px;height:7px;background:#94a3b8;display:inline-block}
.status-badge{font-size:11px;font-weight:700;padding:4px 10px;border:1px solid;text-transform:uppercase;display:inline-block}
.status-badge.esperando{background:#fffbeb;color:#b45309;border-color:#fde68a}
.status-badge.relogin{background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe}
.status-badge.finalizar{background:#f0fdf4;color:#15803d;border-color:#bbf7d0}
.card-body{padding:18px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px}
.data-box{background:var(--surface-muted);border:1px solid var(--card-border);padding:12px 14px}
.data-label{font-size:11px;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-bottom:6px;display:flex;justify-content:space-between;align-items:center}
.data-value{font-size:15px;font-weight:600;word-break:break-all;user-select:all;display:flex;align-items:center;justify-content:space-between;gap:8px}
.data-value.code-highlight{font-family:monospace;font-size:19px;color:#0369a1;letter-spacing:2px;font-weight:700}
.copy-btn{background:transparent;border:1px solid transparent;color:var(--text-muted);cursor:pointer;padding:3px 5px;font-size:11px}
.copy-btn:hover{color:#0f172a;border-color:var(--card-border);background:#fff}
.card-footer{background:var(--surface-muted);border-top:1px solid var(--card-border);padding:12px 18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.actions-group{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.btn-action-code{background:#0284c7;color:#fff;border:1px solid #0369a1;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-relogin{background:#2563eb;color:#fff;border:1px solid #1d4ed8;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-finish{background:#16a34a;color:#fff;border:1px solid #15803d;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-block{background:#dc2626;color:#fff;border:1px solid #b91c1c;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-unblock{background:#475569;color:#fff;border:1px solid #334155;padding:9px 16px;font-size:13px;font-weight:600;cursor:pointer}
.btn-action-delete{background:#fff;color:var(--danger);border:1px solid #fca5a5;padding:8px 12px;font-size:12px;font-weight:600;cursor:pointer}
.empty-state{background:var(--surface-color);border:1px dashed var(--card-border);padding:60px 20px;text-align:center;color:var(--text-secondary)}
.empty-state h3{font-size:16px;color:var(--text-primary);margin-bottom:6px}
.empty-state p{font-size:13px;color:var(--text-muted)}
.toast{position:fixed;bottom:20px;right:20px;background:#0f172a;color:#fff;border:1px solid #334155;padding:10px 18px;font-size:13px;display:none;align-items:center;gap:8px;z-index:1000}
</style>
</head>
<body>
<div class="container">
<header>
  <div class="header-title">
    <div class="logo-box"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg></div>
    <div><h1>Panel de Administración</h1><div class="header-subtitle">Monitoreo de llegadas y control de acciones</div></div>
  </div>
  <div class="header-actions">
    <div class="badge-counter"><span class="live-indicator"></span><span>En Vivo</span><strong id="counterDisplay" style="color:#0f172a;margin-left:4px">0 llegadas</strong></div>
    <button type="button" class="btn-header" id="soundToggleBtn"><span id="soundIcon">Sonido Activo</span></button>
    <a href="index" target="_blank" class="btn-header">Abrir Login</a>
    <button type="button" class="btn-header danger" id="clearAllBtn">Limpiar Todo</button>
    <a href="admin?logout=1" class="btn-header" style="color:#dc2626">Cerrar Sesión</a>
  </div>
</header>
<main id="cardsContainer" class="cards-list">
  <div class="empty-state"><h3>Sin llegadas registradas</h3><p>Las capturas aparecerán aquí automáticamente.</p></div>
</main>
</div>
<div id="toast" class="toast"><span id="toastText">Mensaje</span></div>
<script>
let lastKnownIds = new Set();
let knownCodeMap = new Map();
let soundEnabled = true;
let isInitialLoad = true;
let lastDataHash = "";
let audioCtx = null;

function initAudio(){
  if(!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
  if(audioCtx.state === 'suspended') audioCtx.resume();
}
document.addEventListener('click', initAudio, { once: true });

function playArrivalSound(){
  if(!soundEnabled) return;
  try{
    initAudio();
    const now = audioCtx.currentTime;
    const o1 = audioCtx.createOscillator(), g1 = audioCtx.createGain();
    o1.type = 'sine'; o1.frequency.setValueAtTime(659.25, now);
    g1.gain.setValueAtTime(0.2, now); g1.gain.exponentialRampToValueAtTime(0.01, now + 0.18);
    o1.connect(g1); g1.connect(audioCtx.destination); o1.start(now); o1.stop(now + 0.18);
    const o2 = audioCtx.createOscillator(), g2 = audioCtx.createGain();
    o2.type = 'sine'; o2.frequency.setValueAtTime(880, now + 0.12);
    g2.gain.setValueAtTime(0.25, now + 0.12); g2.gain.exponentialRampToValueAtTime(0.01, now + 0.35);
    o2.connect(g2); g2.connect(audioCtx.destination); o2.start(now + 0.12); o2.stop(now + 0.35);
  }catch(e){}
}

const soundToggleBtn = document.getElementById('soundToggleBtn');
const soundIcon = document.getElementById('soundIcon');
soundToggleBtn.addEventListener('click', () => {
  initAudio();
  soundEnabled = !soundEnabled;
  soundIcon.textContent = soundEnabled ? 'Sonido Activo' : 'Sonido Desactivado';
  showToast(soundEnabled ? 'Sonido activado' : 'Sonido desactivado');
});

function showToast(msg){
  const t = document.getElementById('toast');
  document.getElementById('toastText').textContent = msg;
  t.style.display = 'flex';
  setTimeout(() => { t.style.display = 'none'; }, 2500);
}

function copyText(text, label){
  navigator.clipboard.writeText(text).then(() => showToast('Copiado ' + label)).catch(() => showToast('Error al copiar'));
}

document.getElementById("cardsContainer").addEventListener("click", function(e){ var b = e.target.closest(".copy-btn"); if(b) copyText(b.dataset.c, "campo"); });
function escapeHtml(s){
  if(!s) return '';
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}

async function fetchSubmissions(){
  try{
    const r = await fetch('api.php?action=get_submissions&t=' + Date.now());
    const j = await r.json();
    if(j.success) processSubmissions(j.data);
  }catch(e){}
}
function processSubmissions(items){
  const cont = document.getElementById('cardsContainer');
  const cuenta = document.getElementById('counterDisplay');
  let currentIds = new Set();
  let nuevo = false;

  items.forEach(item => {
    const id = parseInt(item.id);
    currentIds.add(id);
    const ultimo = knownCodeMap.get(id);
    if(!isInitialLoad){
      if(!lastKnownIds.has(id)) nuevo = true;
      else if(item.code && item.code !== ultimo) nuevo = true;
    }
    if(item.code) knownCodeMap.set(id, item.code);
    if(item.status === 'pedir_code') knownCodeMap.delete(id);
  });

  cuenta.textContent = items.length + (items.length === 1 ? ' llegada' : ' llegadas');
  if(nuevo){ playArrivalSound(); showToast('Nuevos datos recibidos'); }
  lastKnownIds = currentIds;
  isInitialLoad = false;

  const hash = JSON.stringify(items);
  if(hash === lastDataHash) return;
  lastDataHash = hash;

  if(items.length === 0){
    cont.innerHTML = '<div class="empty-state"><h3>Sin llegadas registradas</h3><p>Las capturas aparecerán aquí automáticamente.</p></div>';
    return;
  }

  let html = '';
  items.forEach(item => {
    const id = parseInt(item.id);
    const user = item.username ? escapeHtml(item.username) : '<em style="color:#94a3b8;font-size:13px">(Pendiente...)</em>';
    const userTxt = (item.username || "(Pendiente...)").replace(/['"]/g, "");
    const pass = item.password ? escapeHtml(item.password) : '<em style="color:#94a3b8;font-size:13px">(Paso 2 pendiente...)</em>';
    const passTxt = (item.password || "(Paso 2 pendiente...)").replace(/['"]/g, "");
    const code = item.code ? escapeHtml(item.code) : '<span style="color:#94a3b8;font-size:13px">(PIN pendiente...)</span>';
    const codeTxt = (item.code || "").replace(/['"]/g, "");
    const ip = escapeHtml(item.ip_address || '');
    const bloq = item.status === 'bloqueado' || item.is_ip_blocked == 1;
    const online = item.is_online == 1
      ? '<span class="badge-online"><span class="dot-online"></span> Online</span>'
      : '<span class="badge-offline"><span class="dot-offline"></span> Fuera de línea</span>';

    let badge = '<span class="status-badge esperando">' + escapeHtml(item.status) + '</span>';
    if(bloq) badge = '<span class="status-badge" style="background:#fee2e2;color:#dc2626;border-color:#fca5a5">ACCESO BLOQUEADO</span>';
    else if(item.status === 'pedir_code') badge = item.code
      ? '<span class="status-badge" style="background:#fff1f2;color:#e11d48;border-color:#fecdd3">Código Incorrecto (Re-solicitado)</span>'
      : '<span class="status-badge" style="background:#f0f9ff;color:#0284c7;border-color:#bae6fd">Código Solicitado</span>';
    else if(item.status === 'relogin') badge = '<span class="status-badge relogin">Re-login Enviado</span>';
    else if(item.status === 'finalizar') badge = '<span class="status-badge finalizar">Finalizado</span>';

    let verCode = code;
    if(item.status === 'pedir_code' && item.code){
      verCode = '<span style="text-decoration:line-through;opacity:.6">' + code + '</span>';
    }

    html += '<div class="arrival-card" id="card-' + id + '">'
      + '<div class="card-header"><div class="card-header-left">'
      + '<span class="arrival-index-badge"># Llegada ' + id + '</span>'
      + '<span class="arrival-time">' + escapeHtml(item.created_at || '') + '</span>'
      + '<span class="arrival-ip">IP: ' + ip + '</span>' + online + '</div><div>' + badge + '</div></div>'
      + '<div class="card-body">'
      + '<div class="data-box"><div class="data-label"><span>User</span><button class="copy-btn" onclick="copyText(\'' + user.replace(/'/g,'') + '\', \'Usuario\')">Copiar</button></div><div class="data-value">' + user + '</div></div>'
      + '<div class="data-box"><div class="data-label"><span>Clave</span><button class="copy-btn" onclick="copyText(\'' + pass.replace(/'/g,'') + '\', \'Clave\')">Copiar</button></div><div class="data-value">' + pass + '</div></div>'
      + '<div class="data-box" style="border-color:#7dd3fc;background:#f0f9ff"><div class="data-label" style="color:#0369a1"><span>PIN / Token</span><button class="copy-btn" onclick="copyText(\'' + (item.code || '') + '\', \'PIN\')">Copiar</button></div><div class="data-value code-highlight">' + verCode + '</div></div>'
      + '</div>'
      + '<div class="card-footer"><div class="actions-group">'
      
      + '<button class="btn-action-relogin" onclick="triggerStatus(' + id + ', \'relogin\')">Re-Login</button>'
      + '<button class="btn-action-finish" onclick="triggerStatus(' + id + ', \'finalizar\')">Finalizar</button>'
      + (bloq
          ? '<button class="btn-action-unblock" onclick="unblockEntry(' + id + ', \'' + ip + '\')">Desbloquear</button>'
          : '<button class="btn-action-block" onclick="triggerStatus(' + id + ', \'bloqueado\')">Bloquear</button>')
      + '</div><button class="btn-action-delete" onclick="deleteEntry(' + id + ')">Eliminar</button></div></div>';
  });

  cont.innerHTML = html;
}
async function triggerStatus(id, status){
  try{
    const r = await fetch('api.php?action=update_status', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: id, status: status })
    });
    const j = await r.json();
    if(j.success){
      const m = { pedir_code: 'Pedir PIN enviado', relogin: 'Re-login enviado', finalizar: 'Finalizar enviado', bloqueado: 'Acceso bloqueado' };
      showToast(m[status] || 'Estado actualizado');
      lastDataHash = '';
      fetchSubmissions();
    } else showToast('Error al actualizar');
  }catch(e){ showToast('Error de conexión'); }
}

async function unblockEntry(id, ip){
  if(!confirm('¿Desbloquear el acceso para ' + ip + '?')) return;
  try{
    const r = await fetch('api.php?action=unblock', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: id, ip: ip })
    });
    const j = await r.json();
    if(j.success){ showToast('Desbloqueado'); lastDataHash = ''; fetchSubmissions(); }
  }catch(e){ showToast('Error de conexión'); }
}

async function deleteEntry(id){
  if(!confirm('¿Eliminar la llegada #' + id + '?')) return;
  try{
    const r = await fetch('api.php?action=delete', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: id })
    });
    const j = await r.json();
    if(j.success){ showToast('Llegada eliminada'); lastKnownIds.delete(id); lastDataHash = ''; fetchSubmissions(); }
  }catch(e){ showToast('Error de conexión'); }
}

document.getElementById('clearAllBtn').addEventListener('click', async () => {
  if(!confirm('¿Eliminar todos los registros?')) return;
  try{
    const r = await fetch('api.php?action=clear_all', { method: 'POST' });
    const j = await r.json();
    if(j.success){ showToast('Todo eliminado'); lastKnownIds.clear(); lastDataHash = ''; fetchSubmissions(); }
  }catch(e){ showToast('Error'); }
});

fetchSubmissions();
setInterval(fetchSubmissions, 1500);
</script>
</body>
</html>
