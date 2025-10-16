<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Prank Aman: Fake Shutdown</title>
<style>
  :root{
    --bg:#071026;
    --overlay:#000;
    --accent:#ff6b6b;
    --muted:#9aa4b2;
  }
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;background:var(--bg);color:#fff;display:flex;align-items:center;justify-content:center;height:100vh}
  .card{width:100%;max-width:760px;padding:20px;border-radius:12px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));box-shadow:0 10px 30px rgba(0,0,0,0.6)}
  h1{margin:0 0 8px 0;font-size:20px}
  p{margin:0 0 14px;color:var(--muted)}
  .controls{display:flex;gap:10px}
  button{padding:10px 14px;border-radius:8px;border:none;background:#111;color:#fff;cursor:pointer}
  button.ghost{background:transparent;border:1px solid rgba(255,255,255,0.06)}
  /* fullscreen overlay */
  .overlay{
    position:fixed;left:0;top:0;width:100%;height:100%;display:flex;align-items:center;justify-content:center;
    background:linear-gradient(180deg, rgba(0,0,0,0.85), rgba(0,0,0,0.95));
    color:#fff;z-index:9999;flex-direction:column;padding:20px;gap:18px;
    transform:scale(0.98);opacity:0;pointer-events:none;transition:opacity .25s, transform .25s;
  }
  .overlay.show{opacity:1;transform:none;pointer-events:auto}
  .count{font-size:38px;font-weight:700;letter-spacing:2px}
  .small{color:var(--muted);font-size:14px}
  .fake-screen{width:100%;max-width:900px;height:70vh;background:#000;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-direction:column}
  .big-text{font-size:36px}
  .cancel{position:fixed;left:12px;top:12px;background:rgba(255,255,255,0.06);padding:8px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.04)}
  .reveal{font-size:22px;color:var(--accent);font-weight:700}
  .note{margin-top:8px;color:var(--muted);font-size:13px}
</style>
</head>
<body>
  <div class="card">
    <h1>Prank Aman: Fake Shutdown</h1>
    <p>Halaman ini hanya meniru layar shutdown. Tidak mematikan perangkat dan bisa dibatalkan kapan saja. Tekan ESC untuk keluar fullscreen.</p>
    <div class="controls">
      <button id="startBtn">Mulai Prank</button>
      <button class="ghost" id="demoBtn">Lihat Demo (tanpa fullscreen)</button>
    </div>
    <p class="note">Pastikan temanmu tidak keberatan — prank ini hanya untuk hiburan ringan.</p>
  </div>

  <!-- overlay fullscreen -->
  <div id="overlay" class="overlay" role="dialog" aria-hidden="true">
    <div class="fake-screen" id="fakeScreen" tabindex="-1" aria-live="polite">
      <div id="statusText" class="big-text">Shutting down…</div>
      <div id="count" class="count">5</div>
      <div id="small" class="small">Please wait</div>
      <div style="margin-top:18px">
        <button id="cancelBtn" class="cancel">Batal</button>
      </div>
    </div>
  </div>

<script>
  const startBtn = document.getElementById('startBtn');
  const demoBtn = document.getElementById('demoBtn');
  const overlay = document.getElementById('overlay');
  const countEl = document.getElementById('count');
  const statusText = document.getElementById('statusText');
  const cancelBtn = document.getElementById('cancelBtn');

  let timer = null;
  let remaining = 5;

  function showOverlay(fullscreen = true){
    // show overlay
    overlay.classList.add('show');
    overlay.setAttribute('aria-hidden','false');
    remaining = 5;
    countEl.textContent = remaining;
    statusText.textContent = 'Shutting down…';
    // request fullscreen optionally
    if(fullscreen && document.documentElement.requestFullscreen){
      document.documentElement.requestFullscreen().catch(()=>{/* ignore */});
    }
    // start countdown
    timer = setInterval(()=>{
      remaining--;
      countEl.textContent = remaining;
      if(remaining <= 0){
        clearInterval(timer);
        // reveal the prank result
        statusText.textContent = 'Just kidding! 🎉';
        countEl.textContent = '';
        document.getElementById('small').textContent = 'Tekan Batal atau ESC untuk kembali';
      }
    }, 1000);
    // focus for keyboard ESC
    document.getElementById('fakeScreen').focus();
  }

  function hideOverlay(){
    overlay.classList.remove('show');
    overlay.setAttribute('aria-hidden','true');
    clearInterval(timer);
    timer = null;
    // exit fullscreen if needed
    if(document.fullscreenElement){
      document.exitFullscreen().catch(()=>{/* ignore */});
    }
  }

  startBtn.addEventListener('click', ()=> showOverlay(true));
  demoBtn.addEventListener('click', ()=> showOverlay(false));
  cancelBtn.addEventListener('click', hideOverlay);

  // allow ESC to close
  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape'){
      hideOverlay();
    }
  });

  // if user clicks outside, do nothing (keamanan)
  overlay.addEventListener('click', (e)=>{
    if(e.target === overlay) { /* ignore */ }
  });

  // accessibility: ensure overlay hides when fullscreen change is aborted/ended
  document.addEventListener('fullscreenchange', ()=>{
    if(!document.fullscreenElement && overlay.classList.contains('show')){
      // remain shown — but it's fine; user can cancel
    }
  });
</script>
</body>
</html>
